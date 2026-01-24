<?php require_once('header.php'); ?>

<?php
$sellerId = $_SESSION['seller']['seller_id'];

// Handle form submissions
if ($_POST) {
    if (isset($_POST['save_settings'])) {
        // Save seller AI settings
        $personalityTone = $_POST['personality_tone'];
        $systemPrompt = trim($_POST['system_prompt']);
        $confidenceThreshold = (float)$_POST['confidence_threshold'];
        $enabled = isset($_POST['enabled']) ? 1 : 0;
        
        // Insert or update seller-specific settings
        $stmt = $pdo->prepare("
            INSERT INTO tbl_ai_chatbot_settings 
            (seller_id, personality_tone, system_prompt, confidence_threshold, enabled)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            personality_tone = VALUES(personality_tone),
            system_prompt = VALUES(system_prompt),
            confidence_threshold = VALUES(confidence_threshold),
            enabled = VALUES(enabled)
        ");
        
        if ($stmt->execute([$sellerId, $personalityTone, $systemPrompt, $confidenceThreshold, $enabled])) {
            $success_message = "AI chatbot settings saved successfully!";
        } else {
            $error_message = "Failed to save settings.";
        }
    }
    
    if (isset($_POST['add_quick_reply'])) {
        // Add quick reply
        $category = trim($_POST['qr_category']);
        $keywords = json_encode(array_map('trim', explode(',', $_POST['qr_keywords'])));
        $message = trim($_POST['qr_message']);
        
        $stmt = $pdo->prepare("
            INSERT INTO tbl_quick_replies (seller_id, category, trigger_keywords, reply_message, is_active)
            VALUES (?, ?, ?, ?, 1)
        ");
        
        if ($stmt->execute([$sellerId, $category, $keywords, $message])) {
            $success_message = "Quick reply added successfully!";
        }
    }
    
    if (isset($_POST['add_knowledge'])) {
        // Add knowledge base entry
        $title = trim($_POST['kb_title']);
        $content = trim($_POST['kb_content']);
        $contentType = $_POST['kb_type'];
        
        $stmt = $pdo->prepare("
            INSERT INTO tbl_ai_knowledge_base (seller_id, content_type, title, content, is_active)
            VALUES (?, ?, ?, ?, 1)
        ");
        
        if ($stmt->execute([$sellerId, $contentType, $title, $content])) {
            $success_message = "Knowledge base entry added successfully!";
        }
    }
}

// Get seller settings (or use global as fallback)
$stmt = $pdo->prepare("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id = ? LIMIT 1");
$stmt->execute([$sellerId]);
$sellerSettings = $stmt->fetch(PDO::FETCH_ASSOC);

// Get global settings as reference
$stmt = $pdo->query("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1");
$globalSettings = $stmt->fetch(PDO::FETCH_ASSOC);

// Get quick replies
$stmt = $pdo->prepare("SELECT * FROM tbl_quick_replies WHERE seller_id = ? ORDER BY category, created_at DESC");
$stmt->execute([$sellerId]);
$quickReplies = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get knowledge base entries
$stmt = $pdo->prepare("SELECT * FROM tbl_ai_knowledge_base WHERE seller_id = ? ORDER BY created_at DESC");
$stmt->execute([$sellerId]);
$knowledgeBase = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get AI usage stats for this seller
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_ai_messages,
        SUM(l.total_tokens) as total_tokens,
        SUM(l.estimated_cost_usd) as total_cost,
        AVG(l.confidence_score) as avg_confidence
    FROM tbl_ai_conversation_logs l
    INNER JOIN tbl_conversations c ON l.conversation_id = c.conversation_id
    WHERE c.seller_id = ?
    AND l.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
$stmt->execute([$sellerId]);
$aiStats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-robot"></i> AI Chatbot Settings</h3>
                </div>
                <div class="box-body">
                    <p class="help-block">
                        Configure your AI-powered chatbot to automatically respond to customer inquiries. 
                        The AI will learn from your product catalog and custom knowledge base to provide accurate responses.
                    </p>
                    
                    <?php if (!$globalSettings || !$globalSettings['enabled']): ?>
                        <div class="alert alert-warning">
                            <i class="fa fa-warning"></i> <strong>Notice:</strong> AI chatbot is currently disabled system-wide by the administrator.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fa fa-robot"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AI Messages (30d)</span>
                    <span class="info-box-number"><?php echo number_format($aiStats['total_ai_messages'] ?: 0); ?></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-money"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AI Cost (30d)</span>
                    <span class="info-box-number">$<?php echo number_format($aiStats['total_cost'] ?: 0, 4); ?></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-database"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Knowledge Entries</span>
                    <span class="info-box-number"><?php echo count($knowledgeBase); ?></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-red"><i class="fa fa-flash"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Quick Replies</span>
                    <span class="info-box-number"><?php echo count($quickReplies); ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- AI Settings -->
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-cog"></i> AI Configuration</h3>
                </div>
                <form method="POST" action="">
                    <?php $csrf->echoInputField(); ?>
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" name="enabled" value="1" <?php echo ($sellerSettings && $sellerSettings['enabled']) ? 'checked' : ''; ?>>
                                <strong>Enable AI Chatbot for My Shop</strong>
                            </label>
                            <p class="help-block">AI will automatically respond to customer messages when enabled</p>
                        </div>
                        
                        <div class="form-group">
                            <label>AI Personality Tone</label>
                            <select class="form-control" name="personality_tone">
                                <option value="professional" <?php echo ($sellerSettings['personality_tone'] ?? 'professional') == 'professional' ? 'selected' : ''; ?>>Professional</option>
                                <option value="friendly" <?php echo ($sellerSettings['personality_tone'] ?? '') == 'friendly' ? 'selected' : ''; ?>>Friendly</option>
                                <option value="casual" <?php echo ($sellerSettings['personality_tone'] ?? '') == 'casual' ? 'selected' : ''; ?>>Casual</option>
                                <option value="enthusiastic" <?php echo ($sellerSettings['personality_tone'] ?? '') == 'enthusiastic' ? 'selected' : ''; ?>>Enthusiastic</option>
                            </select>
                            <p class="help-block">How the AI should communicate with customers</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Confidence Threshold (0.0 - 1.0)</label>
                            <input type="number" class="form-control" name="confidence_threshold" 
                                   value="<?php echo $sellerSettings['confidence_threshold'] ?? '0.70'; ?>" 
                                   step="0.05" min="0" max="1">
                            <p class="help-block">Minimum AI confidence to auto-respond. Higher = more cautious. Current: <?php echo number_format(($sellerSettings['confidence_threshold'] ?? 0.70) * 100); ?>%</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Custom Instructions for AI (Optional)</label>
                            <textarea class="form-control" name="system_prompt" rows="4" 
                                      placeholder="e.g., Always mention our 30-day return policy. Emphasize free shipping on orders over $50..."><?php echo htmlspecialchars($sellerSettings['system_prompt'] ?? ''); ?></textarea>
                            <p class="help-block">Add specific guidelines for how AI should handle your customers</p>
                        </div>
                        
                        <div class="callout callout-info">
                            <h4><i class="fa fa-info-circle"></i> Global Settings</h4>
                            <p style="margin: 0; font-size: 13px;">
                                Model: <strong><?php echo $globalSettings['ai_model'] ?? 'Not set'; ?></strong> | 
                                Temperature: <strong><?php echo $globalSettings['temperature'] ?? '0.7'; ?></strong> | 
                                Max Tokens: <strong><?php echo $globalSettings['max_tokens'] ?? '500'; ?></strong>
                            </p>
                        </div>
                        
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="save_settings" class="btn btn-primary">
                            <i class="fa fa-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Replies -->
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-flash"></i> Quick Replies</h3>
                    <button type="button" class="btn btn-success btn-sm pull-right" data-toggle="modal" data-target="#addQuickReplyModal">
                        <i class="fa fa-plus"></i> Add Quick Reply
                    </button>
                </div>
                <div class="box-body">
                    <p class="help-block">Instant responses for common questions (checked before AI)</p>
                    
                    <?php if (empty($quickReplies)): ?>
                        <p class="text-muted text-center" style="padding: 20px;">No quick replies yet</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-condensed">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Keywords</th>
                                        <th>Message</th>
                                        <th width="80">Used</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($quickReplies as $qr): ?>
                                        <tr>
                                            <td><span class="label label-info"><?php echo htmlspecialchars($qr['category']); ?></span></td>
                                            <td style="font-size: 11px;"><?php echo implode(', ', array_slice(json_decode($qr['trigger_keywords'], true), 0, 3)); ?></td>
                                            <td style="font-size: 11px;"><?php echo htmlspecialchars(substr($qr['reply_message'], 0, 40)) . '...'; ?></td>
                                            <td><?php echo $qr['usage_count']; ?>x</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Knowledge Base -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-book"></i> My Knowledge Base</h3>
                    <button type="button" class="btn btn-warning btn-sm pull-right" data-toggle="modal" data-target="#addKnowledgeModal">
                        <i class="fa fa-plus"></i> Add Entry
                    </button>
                </div>
                <div class="box-body">
                    <p class="help-block">Train your AI with shop-specific information (FAQs, policies, shipping info)</p>
                    
                    <?php if (empty($knowledgeBase)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-lightbulb-o"></i> No knowledge base entries yet. Add FAQs, policies, and product information to help AI provide better responses.
                        </div>
                    <?php else: ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="15%">Type</th>
                                    <th width="25%">Title</th>
                                    <th width="50%">Content Preview</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($knowledgeBase as $kb): ?>
                                    <tr>
                                        <td><span class="label label-warning"><?php echo $kb['content_type']; ?></span></td>
                                        <td><?php echo htmlspecialchars($kb['title']); ?></td>
                                        <td style="font-size: 12px;"><?php echo htmlspecialchars(substr($kb['content'], 0, 120)) . '...'; ?></td>
                                        <td>
                                            <a href="?delete_kb=<?php echo $kb['kb_id']; ?>" class="btn btn-danger btn-xs" 
                                               onclick="return confirm('Delete this entry?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
</section>

<!-- Add Quick Reply Modal -->
<div class="modal fade" id="addQuickReplyModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <?php $csrf->echoInputField(); ?>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-plus"></i> Add Quick Reply</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" class="form-control" name="qr_category" required placeholder="e.g., Shipping, Returns, Hours">
                    </div>
                    <div class="form-group">
                        <label>Trigger Keywords (comma-separated)</label>
                        <input type="text" class="form-control" name="qr_keywords" required placeholder="e.g., shipping, delivery, how long">
                    </div>
                    <div class="form-group">
                        <label>Reply Message</label>
                        <textarea class="form-control" name="qr_message" rows="3" required placeholder="The response customers will receive..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_quick_reply" class="btn btn-success">
                        <i class="fa fa-save"></i> Add Quick Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Knowledge Modal -->
<div class="modal fade" id="addKnowledgeModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <?php $csrf->echoInputField(); ?>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-plus"></i> Add Knowledge Base Entry</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Type</label>
                        <select class="form-control" name="kb_type" required>
                            <option value="faq">FAQ</option>
                            <option value="policy">Policy</option>
                            <option value="shipping">Shipping Info</option>
                            <option value="product">Product Info</option>
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" class="form-control" name="kb_title" required placeholder="e.g., What is our return policy?">
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea class="form-control" name="kb_content" rows="5" required placeholder="Detailed information that AI will use to answer questions..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_knowledge" class="btn btn-warning">
                        <i class="fa fa-save"></i> Add Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
