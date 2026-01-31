<?php require_once('header.php'); ?>

<?php
// Include required classes
require_once('../admin/inc/MessageManager.php');
require_once('../admin/inc/AIChatbotManager.php');

$messageManager = new MessageManager($pdo);
$aiChatbot = new AIChatbotManager($pdo);
$messageManager->setAIChatbot($aiChatbot);
$aiChatbot->setMessageManager($messageManager);

$sellerId = $_SESSION['seller']['seller_id'];
$selectedConversationId = isset($_GET['conversation_id']) ? (int)$_GET['conversation_id'] : null;

// Get all conversations for this seller
$conversations = $messageManager->getConversations('seller', $sellerId);

// Get selected conversation details and messages
$selectedConversation = null;
$messages = [];
if ($selectedConversationId) {
    $selectedConversation = $messageManager->getConversationDetails($selectedConversationId);
    
    // Verify this conversation belongs to this seller
    if ($selectedConversation && $selectedConversation['seller_id'] == $sellerId) {
        // Query messages directly (like admin does) to avoid potential issues
        $stmt = $pdo->prepare("
            SELECT m.*,
                   CASE 
                       WHEN m.sender_type = 'customer' THEN cu.cust_name
                       WHEN m.sender_type = 'seller' THEN s.seller_name
                       WHEN m.sender_type = 'ai_bot' THEN 'AI Assistant'
                       ELSE 'Admin'
                   END as sender_name
            FROM tbl_messages m
            LEFT JOIN tbl_customer cu ON m.sender_type = 'customer' AND m.sender_id = cu.cust_id
            LEFT JOIN tbl_seller s ON m.sender_type = 'seller' AND m.sender_id = s.seller_id
            WHERE m.conversation_id = ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$selectedConversationId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Mark as read
        $messageManager->markAsRead($selectedConversationId, $sellerId, 'seller');
    } else {
        $selectedConversationId = null;
    }
}
?>

<style>
.messages-container {
    display: flex;
    height: calc(100vh - 250px);
    min-height: 600px;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}

.conversations-sidebar {
    width: 350px;
    border-right: 1px solid #ddd;
    display: flex;
    flex-direction: column;
}

.conversations-header {
    padding: 20px;
    background: #008d4c;
    color: white;
    border-bottom: 1px solid #007a3d;
}

.conversations-list {
    flex: 1;
    overflow-y: auto;
}

.conversation-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: background 0.2s;
}

.conversation-item:hover {
    background: #f8f9fa;
}

.conversation-item.active {
    background: #d4edda;
    border-left: 3px solid #008d4c;
}

.conversation-item.unread {
    background: #fff3cd;
}

.conversation-customer {
    font-weight: 600;
    margin-bottom: 5px;
}

.conversation-preview {
    color: #666;
    font-size: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.conversation-time {
    color: #999;
    font-size: 12px;
    margin-top: 5px;
}

.unread-badge {
    background: #dc3545;
    color: white;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: bold;
    float: right;
}

.chat-area {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chat-header {
    padding: 20px;
    background: #008d4c;
    color: white;
    border-bottom: 1px solid #007a3d;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ai-toggle-btn {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.2s;
}

.ai-toggle-btn:hover {
    background: rgba(255,255,255,0.3);
}

.ai-toggle-btn.enabled {
    background: #28a745;
    border-color: #28a745;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f5f5f5;
}

.message {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
}

.message.seller {
    justify-content: flex-end;
}

.message-bubble {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 18px;
    position: relative;
}

.message.seller .message-bubble {
    background: #008d4c;
    color: white;
}

.message.customer .message-bubble {
    background: white;
    border: 1px solid #e0e0e0;
}

.message.ai_bot .message-bubble {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.message-sender {
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 4px;
    opacity: 0.8;
}

.message-time {
    font-size: 10px;
    margin-top: 4px;
    opacity: 0.7;
}

.ai-badge {
    display: inline-block;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 10px;
    margin-left: 5px;
}

.chat-input-area {
    padding: 20px;
    background: #fff;
    border-top: 1px solid #ddd;
}

.chat-input-form {
    display: flex;
    gap: 10px;
}

.chat-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 24px;
    font-size: 14px;
}

.chat-send-btn {
    padding: 12px 24px;
    background: #008d4c;
    color: white;
    border: none;
    border-radius: 24px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.2s;
}

.chat-send-btn:hover {
    background: #007a3d;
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
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.3;
}

/* AI Suggestion Styles */
.ai-suggest-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid #667eea;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.ai-suggest-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.ai-suggest-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.ai-suggest-btn.loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.ai-suggestion-card {
    background: linear-gradient(135deg, #f8f9ff 0%, #f3e8ff 100%);
    border: 1px solid #e0d4ff;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.ai-suggestion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    font-weight: 600;
    color: #667eea;
}

.ai-suggestion-close {
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    font-size: 16px;
}

.ai-suggestion-close:hover {
    color: #333;
}

.ai-suggestion-content {
    background: white;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
    line-height: 1.5;
}

.ai-suggestion-actions {
    display: flex;
    gap: 10px;
}
</style>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-comments"></i> Messages</h3>
                </div>
                <div class="box-body">
                    <div class="messages-container">
                        <!-- Conversations Sidebar -->
                        <div class="conversations-sidebar">
                            <div class="conversations-header">
                                <h4 style="margin: 0;">Customer Conversations</h4>
                            </div>
                            <div class="conversations-list">
                                <?php if (empty($conversations)): ?>
                                    <div style="padding: 40px 20px; text-align: center; color: #999;">
                                        <i class="fa fa-inbox" style="font-size: 48px; opacity: 0.3; margin-bottom: 10px; display: block;"></i>
                                        <p>No conversations yet</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($conversations as $conv): ?>
                                        <div class="conversation-item <?php echo $conv['conversation_id'] == $selectedConversationId ? 'active' : ''; ?> <?php echo $conv['unread_count'] > 0 ? 'unread' : ''; ?>"
                                             onclick="window.location.href='messages.php?conversation_id=<?php echo $conv['conversation_id']; ?>'">
                                            <div class="conversation-customer">
                                                <?php echo htmlspecialchars($conv['customer_name']); ?>
                                                <?php if ($conv['unread_count'] > 0): ?>
                                                    <span class="unread-badge"><?php echo $conv['unread_count']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="conversation-preview">
                                                <?php echo htmlspecialchars(substr($conv['last_message'] ?: 'No messages yet', 0, 50)); ?>
                                            </div>
                                            <div class="conversation-time">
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
                                    <div>
                                        <h4 style="margin: 0;">
                                            <?php echo htmlspecialchars($selectedConversation['customer_name']); ?>
                                        </h4>
                                        <small><?php echo htmlspecialchars($selectedConversation['customer_email']); ?></small>
                                    </div>
                                    <div>
                                        <button class="ai-toggle-btn <?php echo $selectedConversation['ai_enabled'] ? 'enabled' : ''; ?>" 
                                                id="aiToggleBtn"
                                                onclick="toggleAI(<?php echo $selectedConversationId; ?>)">
                                            <i class="fa fa-robot"></i>
                                            AI: <?php echo $selectedConversation['ai_enabled'] ? 'ON' : 'OFF'; ?>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Messages -->
                                <div class="chat-messages" id="chatMessages">
                                    <?php if (!empty($messages) && is_array($messages)): ?>
                                    <?php foreach ($messages as $msg): ?>
                                        <div class="message <?php echo strtolower($msg['sender_type']); ?>">
                                            <div class="message-bubble">
                                                <?php if ($msg['sender_type'] !== 'seller'): ?>
                                                    <div class="message-sender">
                                                        <?php echo htmlspecialchars($msg['sender_name']); ?>
                                                        <?php if ($msg['is_ai_generated']): ?>
                                                            <span class="ai-badge"><i class="fa fa-robot"></i> AI</span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div><?php echo nl2br(htmlspecialchars($msg['message_content'])); ?></div>
                                                <div class="message-time">
                                                    <?php echo date('g:i A', strtotime($msg['created_at'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                        <p style="text-align: center; color: #999; padding: 20px;">No messages yet. The customer will be notified when you reply.</p>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Input Area -->
                                <div class="chat-input-area">
                                    <!-- AI Suggestion Card -->
                                    <div id="aiSuggestionCard" class="ai-suggestion-card" style="display: none;">
                                        <div class="ai-suggestion-header">
                                            <span><i class="fa fa-magic"></i> AI Suggested Reply</span>
                                            <button type="button" class="ai-suggestion-close" onclick="dismissSuggestion()">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="ai-suggestion-content" id="aiSuggestionText"></div>
                                        <div class="ai-suggestion-actions">
                                            <button type="button" class="btn btn-success btn-sm" onclick="useSuggestion()">
                                                <i class="fa fa-check"></i> Use This
                                            </button>
                                            <button type="button" class="btn btn-default btn-sm" onclick="editSuggestion()">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-default btn-sm" onclick="dismissSuggestion()">
                                                <i class="fa fa-times"></i> Dismiss
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <form class="chat-input-form" id="messageForm">
                                        <input type="hidden" name="conversation_id" value="<?php echo $selectedConversationId; ?>">
                                        <button type="button" class="ai-suggest-btn" id="aiSuggestBtn" onclick="getAISuggestion(<?php echo $selectedConversationId; ?>)" title="Get AI Suggestion">
                                            <i class="fa fa-magic"></i>
                                        </button>
                                        <input type="text" 
                                               class="chat-input" 
                                               name="message" 
                                               id="messageInput"
                                               placeholder="Type your message..." 
                                               required
                                               autocomplete="off">
                                        <button type="submit" class="chat-send-btn">
                                            <i class="fa fa-paper-plane"></i> Send
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <!-- Empty State -->
                                <div class="empty-state">
                                    <i class="fa fa-comments"></i>
                                    <h4>Select a conversation</h4>
                                    <p>Choose a customer conversation from the left to start messaging</p>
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

// Scroll to bottom on page load
scrollToBottom();

// Toggle AI for conversation
function toggleAI(conversationId) {
    fetch('message-toggle-ai.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'conversation_id=' + conversationId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Failed to toggle AI: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to toggle AI');
    });
}

// Handle message form submission
<?php if ($selectedConversationId): ?>
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const messageInput = document.getElementById('messageInput');
    const message = messageInput.value.trim();
    
    if (!message) return;
    
    // Disable input while sending
    messageInput.disabled = true;
    
    // Send message via AJAX
    fetch('message-send.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'conversation_id=<?php echo $selectedConversationId; ?>&message=' + encodeURIComponent(message)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Failed to send message: ' + (data.error || 'Unknown error'));
            messageInput.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to send message');
        messageInput.disabled = false;
    });
});

// Poll for new messages every 3 seconds
setInterval(function() {
    fetch('message-fetch.php?conversation_id=<?php echo $selectedConversationId; ?>')
        .then(response => response.json())
        .then(data => {
            if (data.new_messages && data.new_messages > 0) {
                window.location.reload();
            }
        })
        .catch(error => console.error('Polling error:', error));
}, 3000);

// AI Suggestion functionality
let currentSuggestion = '';

function getAISuggestion(conversationId) {
    const btn = document.getElementById('aiSuggestBtn');
    const card = document.getElementById('aiSuggestionCard');
    const textContainer = document.getElementById('aiSuggestionText');
    
    // Show loading state
    btn.disabled = true;
    btn.classList.add('loading');
    btn.innerHTML = '<i class="fa fa-spinner"></i>';
    
    fetch('ai-suggest-reply.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'conversation_id=' + conversationId
    })
    .then(response => {
        // First check if response is ok
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error('HTTP ' + response.status + ': ' + text.substring(0, 200));
            });
        }
        return response.text(); // Get as text first
    })
    .then(text => {
        // Try to parse as JSON
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error('Invalid JSON response: ' + text.substring(0, 200));
        }
        
        btn.disabled = false;
        btn.classList.remove('loading');
        btn.innerHTML = '<i class="fa fa-magic"></i>';
        
        if (data.success) {
            currentSuggestion = data.suggestion;
            textContainer.textContent = data.suggestion;
            card.style.display = 'block';
        } else {
            // Show debug info if available
            let errorMsg = 'Could not generate suggestion: ' + (data.error || 'Unknown error');
            if (data.debug) {
                errorMsg += '\n\nDebug Info:\n' + JSON.stringify(data.debug, null, 2);
            }
            alert(errorMsg);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.classList.remove('loading');
        btn.innerHTML = '<i class="fa fa-magic"></i>';
        alert('Failed to get AI suggestion\n\nDetails: ' + error.message);
    });
}

function useSuggestion() {
    const messageInput = document.getElementById('messageInput');
    messageInput.value = currentSuggestion;
    dismissSuggestion();
    messageInput.focus();
}

function editSuggestion() {
    const messageInput = document.getElementById('messageInput');
    messageInput.value = currentSuggestion;
    dismissSuggestion();
    messageInput.focus();
    messageInput.select();
}

function dismissSuggestion() {
    document.getElementById('aiSuggestionCard').style.display = 'none';
    currentSuggestion = '';
}
<?php endif; ?>
</script>

<?php require_once('footer.php'); ?>
