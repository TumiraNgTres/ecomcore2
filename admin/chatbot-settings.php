<?php require_once('header.php'); ?>

<?php
// Handle form submissions
if ($_POST) {
    if (isset($_POST['save_global_settings'])) {
        // Save global AI settings
        $apiKey = trim($_POST['api_key']);
        $aiProvider = $_POST['ai_provider'] ?? 'openai';
        $aiModel = $_POST['ai_model'];
        $temperature = (float)$_POST['temperature'];
        $maxTokens = (int)$_POST['max_tokens'];
        $systemPrompt = trim($_POST['system_prompt']);
        $personalityTone = $_POST['personality_tone'];
        $confidenceThreshold = (float)$_POST['confidence_threshold'];
        $monthlyCostLimit = (float)$_POST['monthly_cost_limit'];
        $enabled = isset($_POST['enabled']) ? 1 : 0;
        
        // Check if global settings exist
        $checkStmt = $pdo->prepare("SELECT setting_id FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1");
        $checkStmt->execute();
        $existingSettings = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingSettings) {
            // Update existing settings
            $stmt = $pdo->prepare("
                UPDATE tbl_ai_chatbot_settings SET
                api_key_encrypted = ?,
                ai_provider = ?,
                ai_model = ?,
                temperature = ?,
                max_tokens = ?,
                system_prompt = ?,
                personality_tone = ?,
                confidence_threshold = ?,
                monthly_cost_limit = ?,
                enabled = ?,
                updated_at = NOW()
                WHERE seller_id IS NULL
            ");
            $success = $stmt->execute([$apiKey, $aiProvider, $aiModel, $temperature, $maxTokens, $systemPrompt, 
                                       $personalityTone, $confidenceThreshold, $monthlyCostLimit, $enabled]);
        } else {
            // Insert new settings
            $stmt = $pdo->prepare("
                INSERT INTO tbl_ai_chatbot_settings 
                (seller_id, api_key_encrypted, ai_provider, ai_model, temperature, max_tokens, system_prompt, 
                 personality_tone, confidence_threshold, monthly_cost_limit, enabled)
                VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $success = $stmt->execute([$apiKey, $aiProvider, $aiModel, $temperature, $maxTokens, $systemPrompt, 
                                       $personalityTone, $confidenceThreshold, $monthlyCostLimit, $enabled]);
        }
        
        if ($success) {
            $success_message = "Global AI settings saved successfully!";
        } else {
            $error_message = "Failed to save settings.";
        }
    }
    
    if (isset($_POST['add_knowledge'])) {
        // Add knowledge base entry
        $title = trim($_POST['kb_title']);
        $content = trim($_POST['kb_content']);
        $contentType = $_POST['kb_type'];
        
        $stmt = $pdo->prepare("
            INSERT INTO tbl_ai_knowledge_base (seller_id, content_type, title, content, is_active)
            VALUES (NULL, ?, ?, ?, 1)
        ");
        
        if ($stmt->execute([$contentType, $title, $content])) {
            $success_message = "Knowledge base entry added successfully!";
        }
    }
    
    if (isset($_POST['reset_costs'])) {
        // Reset monthly costs
        $stmt = $pdo->prepare("UPDATE tbl_ai_chatbot_settings SET current_month_cost = 0");
        $stmt->execute();
        $success_message = "Monthly costs reset successfully!";
    }
    
    if (isset($_GET['delete_kb'])) {
        // Delete knowledge base entry
        $kbId = (int)$_GET['delete_kb'];
        $stmt = $pdo->prepare("DELETE FROM tbl_ai_knowledge_base WHERE kb_id = ? AND seller_id IS NULL");
        if ($stmt->execute([$kbId])) {
            $success_message = "Knowledge base entry deleted successfully!";
        } else {
            $error_message = "Failed to delete knowledge base entry.";
        }
    }
}

// Get global settings
$stmt = $pdo->prepare("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1");
$stmt->execute();
$globalSettings = $stmt->fetch(PDO::FETCH_ASSOC);

// Get knowledge base entries
$stmt = $pdo->query("SELECT * FROM tbl_ai_knowledge_base WHERE seller_id IS NULL ORDER BY created_at DESC");
$knowledgeBase = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get AI usage statistics
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_ai_messages,
        SUM(total_tokens) as total_tokens,
        SUM(estimated_cost_usd) as total_cost,
        AVG(confidence_score) as avg_confidence,
        AVG(response_time_ms) as avg_response_time
    FROM tbl_ai_conversation_logs
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
$aiStats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get seller-specific settings count
$stmt = $pdo->query("SELECT COUNT(*) as count FROM tbl_ai_chatbot_settings WHERE seller_id IS NOT NULL");
$sellerSettingsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>

<section class="content-header">
    <h1>AI Chatbot Settings</h1>
    <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">AI Chatbot Settings</li>
    </ol>
</section>

<section class="content">
    
    <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>
    
    <!-- AI Statistics -->
    <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fa fa-robot"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AI Messages (30d)</span>
                    <span class="info-box-number"><?php echo number_format($aiStats['total_ai_messages'] ?: 0); ?></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-money"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost (30d)</span>
                    <span class="info-box-number">$<?php echo number_format($aiStats['total_cost'] ?: 0, 4); ?></span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-line-chart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Confidence</span>
                    <span class="info-box-number"><?php echo number_format(($aiStats['avg_confidence'] ?: 0) * 100, 1); ?>%</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-red"><i class="fa fa-tachometer"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Response Time</span>
                    <span class="info-box-number"><?php echo number_format($aiStats['avg_response_time'] ?: 0); ?>ms</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Global AI Settings -->
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-cog"></i> Global AI Configuration</h3>
                </div>
                <form method="POST" action="">
                    <?php $csrf->echoInputField(); ?>
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="enabled" value="1" <?php echo ($globalSettings && $globalSettings['enabled']) ? 'checked' : ''; ?>>
                                Enable AI Chatbot System-Wide
                            </label>
                            <p class="help-block">Master switch for AI chatbot functionality</p>
                        </div>
                        
                        
                        <div class="form-group">
                            <label>AI Provider *</label>
                            <select class="form-control" name="ai_provider" id="ai_provider">
                                <option value="openai" <?php echo ($globalSettings['ai_provider'] ?? 'openai') == 'openai' ? 'selected' : ''; ?>>OpenAI (GPT Models)</option>
                                <option value="gemini" <?php echo ($globalSettings['ai_provider'] ?? '') == 'gemini' ? 'selected' : ''; ?>>Google Gemini (FREE)</option>
                            </select>
                            <p class="help-block">
                                <strong>Google Gemini</strong>: Free tier with 1,500 requests/day, no credit card required<br>
                                <strong>OpenAI</strong>: Paid API with superior quality, requires payment method
                            </p>
                        </div>
                        
                        <div class="form-group">
                            <label><span id="provider-label">API Key</span> *</label>
                            <input type="password" class="form-control" name="api_key" 
                                   value="<?php echo htmlspecialchars($globalSettings['api_key_encrypted'] ?? ''); ?>" 
                                   placeholder="" id="api_key_input">
                            <p class="help-block" id="api_key_help">
                                <!-- Dynamic content will be set by JavaScript -->
                            </p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>AI Model</label>
                                    <select class="form-control" name="ai_model" id="ai_model">
                                        <!-- Options will be populated by JavaScript based on provider -->
                                        <option value="<?php echo htmlspecialchars($globalSettings['ai_model'] ?? 'gpt-3.5-turbo'); ?>">
                                            <?php echo htmlspecialchars($globalSettings['ai_model'] ?? 'gpt-3.5-turbo'); ?>
                                        </option>
                                    </select>
                                    <p class="help-block" id="model_help">Select the AI model to use</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Personality Tone</label>
                                    <select class="form-control" name="personality_tone">
                                        <option value="professional" <?php echo ($globalSettings['personality_tone'] ?? '') == 'professional' ? 'selected' : ''; ?>>Professional</option>
                                        <option value="friendly" <?php echo ($globalSettings['personality_tone'] ?? '') == 'friendly' ? 'selected' : ''; ?>>Friendly</option>
                                        <option value="casual" <?php echo ($globalSettings['personality_tone'] ?? '') == 'casual' ? 'selected' : ''; ?>>Casual</option>
                                        <option value="enthusiastic" <?php echo ($globalSettings['personality_tone'] ?? '') == 'enthusiastic' ? 'selected' : ''; ?>>Enthusiastic</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Temperature (0.0 - 1.0)</label>
                                    <input type="number" class="form-control" name="temperature" 
                                           value="<?php echo $globalSettings['temperature'] ?? '0.70'; ?>" 
                                           step="0.01" min="0" max="1">
                                    <p class="help-block">Creativity level</p>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Max Tokens</label>
                                    <input type="number" class="form-control" name="max_tokens" 
                                           value="<?php echo $globalSettings['max_tokens'] ?? '500'; ?>">
                                    <p class="help-block">Response length limit</p>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Confidence Threshold</label>
                                    <input type="number" class="form-control" name="confidence_threshold" 
                                           value="<?php echo $globalSettings['confidence_threshold'] ?? '0.70'; ?>" 
                                           step="0.01" min="0" max="1">
                                    <p class="help-block">Min confidence to respond</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>System Prompt</label>
                            <textarea class="form-control" name="system_prompt" rows="4" placeholder="Instructions for AI behavior..."><?php echo htmlspecialchars($globalSettings['system_prompt'] ?? 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise.'); ?></textarea>
                            <p class="help-block">Define how the AI should behave and respond</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Monthly Cost Limit (USD)</label>
                            <input type="number" class="form-control" name="monthly_cost_limit" 
                                   value="<?php echo $globalSettings['monthly_cost_limit'] ?? '100.00'; ?>" 
                                   step="0.01">
                            <p class="help-block">
                                Current month: $<?php echo number_format($globalSettings['current_month_cost'] ?? 0, 2); ?> / 
                                $<?php echo number_format($globalSettings['monthly_cost_limit'] ?? 100, 2); ?>
                            </p>
                        </div>
                        
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="save_global_settings" class="btn btn-primary">
                            <i class="fa fa-save"></i> Save Global Settings
                        </button>
                        <button type="submit" name="reset_costs" class="btn btn-warning pull-right" 
                                onclick="return confirm('Reset monthly costs for all sellers?')">
                            <i class="fa fa-refresh"></i> Reset Monthly Costs
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-info-circle"></i> System Status</h3>
                </div>
                <div class="box-body">
                    <dl class="dl-horizontal">
                        <dt>AI Status:</dt>
                        <dd>
                            <?php if ($globalSettings && $globalSettings['enabled']): ?>
                                <span class="label label-success">Enabled</span>
                            <?php else: ?>
                                <span class="label label-danger">Disabled</span>
                            <?php endif; ?>
                        </dd>
                        
                        <dt>API Key:</dt>
                        <dd>
                            <?php if ($globalSettings && $globalSettings['api_key_encrypted']): ?>
                                <span class="label label-success">Configured</span>
                            <?php else: ?>
                                <span class="label label-warning">Not Set</span>
                            <?php endif; ?>
                        </dd>
                        
                        <dt>AI Provider:</dt>
                        <dd>
                            <?php if ($globalSettings && $globalSettings['ai_provider'] == 'gemini'): ?>
                                <span class="label label-info">Gemini (Free)</span>
                            <?php else: ?>
                                <span class="label label-primary">OpenAI</span>
                            <?php endif; ?>
                        </dd>
                        
                        <dt>Current Model:</dt>
                        <dd><?php echo $globalSettings['ai_model'] ?? 'Not set'; ?></dd>
                        
                        <dt>Sellers w/ AI:</dt>
                        <dd><?php echo $sellerSettingsCount; ?> sellers</dd>
                        
                        <dt>Knowledge Entries:</dt>
                        <dd><?php echo count($knowledgeBase); ?> entries</dd>
                        
                        <dt>Total Tokens (30d):</dt>
                        <dd><?php echo number_format($aiStats['total_tokens'] ?: 0); ?></dd>
                    </dl>
                </div>
            </div>
            
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-book"></i> Quick Actions</h3>
                </div>
                <div class="box-body">
                    <a href="messages.php" class="btn btn-block btn-default">
                        <i class="fa fa-comments"></i> View All Messages
                    </a>
                    <a href="#kb-section" class="btn btn-block btn-default">
                        <i class="fa fa-database"></i> Manage Knowledge Base
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Knowledge Base -->
    <div class="row" id="kb-section">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-database"></i> Global Knowledge Base</h3>
                    <button type="button" class="btn btn-success btn-sm pull-right" data-toggle="modal" data-target="#addKnowledgeModal">
                        <i class="fa fa-plus"></i> Add Entry
                    </button>
                </div>
                <div class="box-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="20%">Type</th>
                                <th width="30%">Title</th>
                                <th width="40%">Content Preview</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($knowledgeBase)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No knowledge base entries yet</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($knowledgeBase as $kb): ?>
                                    <tr>
                                        <td><span class="label label-info"><?php echo $kb['content_type']; ?></span></td>
                                        <td><?php echo htmlspecialchars($kb['title']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($kb['content'], 0, 100)) . '...'; ?></td>
                                        <td>
                                            <a href="?delete_kb=<?php echo $kb['kb_id']; ?>" class="btn btn-danger btn-xs" 
                                               onclick="return confirm('Delete this entry?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</section>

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
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" class="form-control" name="kb_title" required placeholder="e.g., Return Policy">
                    </div>
                    <div class="form-group">
                        <label>Content</label>
                        <textarea class="form-control" name="kb_content" rows="5" required placeholder="Enter detailed information..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_knowledge" class="btn btn-success">
                        <i class="fa fa-save"></i> Add Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Dynamic form updates based on AI provider
document.addEventListener('DOMContentLoaded', function() {
    const providerSelect = document.getElementById('ai_provider');
    const apiKeyLabel = document.getElementById('provider-label');
    const apiKeyInput = document.getElementById('api_key_input');
    const apiKeyHelp = document.getElementById('api_key_help');
    const modelSelect = document.getElementById('ai_model');
    const modelHelp = document.getElementById('model_help');
    
    // Model options for each provider
    const modelOptions = {
        'openai': [
            { value: 'gpt-3.5-turbo', label: 'GPT-3.5 Turbo (Faster, Cheaper)' },
            { value: 'gpt-4', label: 'GPT-4 (Smarter, More Expensive)' },
            { value: 'gpt-4-turbo', label: 'GPT-4 Turbo' }
        ],
        'gemini': [
            { value: 'gemini-flash-latest', label: 'Gemini Flash (Fastest, FREE)' },
            { value: 'gemini-pro-latest', label: 'Gemini Pro (Smarter, FREE)' },
            { value: 'gemini-2.0-flash', label: 'Gemini 2.0 Flash (Newest)' }
        ]
    };
    
    function updateFormForProvider() {
        const provider = providerSelect.value;
        
        // Update API key field
        if (provider === 'gemini') {
            apiKeyLabel.textContent = 'Google Gemini API Key';
            apiKeyInput.placeholder = 'AIza...';
            apiKeyHelp.innerHTML = 'Get your FREE API key from <a href="https://makersuite.google.com/app/apikey" target="_blank">Google AI Studio</a>';
        } else {
            apiKeyLabel.textContent = 'OpenAI API Key';
            apiKeyInput.placeholder = 'sk-...';
            apiKeyHelp.innerHTML = 'Get your API key from <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Platform</a>';
        }
        
        // Update model dropdown
        const currentModel = modelSelect.value;
        modelSelect.innerHTML = ''; // Clear existing options
        
        const models = modelOptions[provider] || modelOptions['openai'];
        models.forEach(model => {
            const option = document.createElement('option');
            option.value = model.value;
            option.textContent = model.label;
            // Keep selection if model exists for new provider
            if (model.value === currentModel) {
                option.selected = true;
            }
            modelSelect.appendChild(option);
        });
        
        // If current model doesn't exist for this provider, select first option
        if (!modelSelect.querySelector('option[selected]')) {
            modelSelect.selectedIndex = 0;
        }
        
        // Update help text
        if (provider === 'gemini') {
            modelHelp.textContent = 'All Gemini models are FREE with generous limits';
        } else {
            modelHelp.textContent = 'OpenAI models are paid with varying costs';
        }
    }
    
    // Update on page load
    updateFormForProvider();
    
    // Update when provider changes
    providerSelect.addEventListener('change', updateFormForProvider);
});
</script>

<?php require_once('footer.php'); ?>
