/**
 * Messaging UI/UX Enhancement JavaScript
 * Adds smooth animations, typing indicators, and better user feedback
 */

class MessagingEnhancer {
    constructor() {
        this.initScrollButton();
        this.initSmoothScroll();
        this.initMessageAnimations();
        this.initTypingIndicator();
        this.initSoundNotifications();
    }
    
    /**
     * Initialize scroll-to-bottom button
     */
    initScrollButton() {
        const chatMessages = document.getElementById('chatMessages');
        if (!chatMessages) return;
        
        // Create scroll button
        const scrollBtn = document.createElement('button');
        scrollBtn.className = 'scroll-to-bottom';
        scrollBtn.innerHTML = '<i class="fa fa-arrow-down"></i>';
        scrollBtn.title = 'Scroll to bottom';
        
        chatMessages.parentElement.style.position = 'relative';
        chatMessages.parentElement.appendChild(scrollBtn);
        
        // Show/hide based on scroll position
        chatMessages.addEventListener('scroll', () => {
            const isAtBottom = chatMessages.scrollHeight - chatMessages.scrollTop <= chatMessages.clientHeight + 100;
            scrollBtn.classList.toggle('show', !isAtBottom);
        });
        
        // Scroll to bottom on click
        scrollBtn.addEventListener('click', () => {
            this.smoothScrollToBottom(chatMessages);
        });
    }
    
    /**
     * Smooth scroll to bottom
     */
    smoothScrollToBottom(element) {
        element.scrollTo({
            top: element.scrollHeight,
            behavior: 'smooth'
        });
    }
    
    /**
     * Initialize smooth scroll animations
     */
    initSmoothScroll() {
        const chatMessages = document.getElementById('chatMessages');
        if (chatMessages) {
            // Scroll to bottom on load
            setTimeout(() => this.smoothScrollToBottom(chatMessages), 100);
        }
    }
    
    /**
     * Add animations to new messages
     */
    initMessageAnimations() {
        const messages = document.querySelectorAll('.message');
        messages.forEach((message, index) => {
            message.style.animationDelay = `${index * 0.05}s`;
        });
    }
    
    /**
     * Show typing indicator when sending message
     */
    initTypingIndicator() {
        const messageForm = document.getElementById('messageForm');
        if (!messageForm) return;
        
        messageForm.addEventListener('submit', (e) => {
            const chatMessages = document.getElementById('chatMessages');
            if (!chatMessages) return;
            
            // Show typing indicator
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message seller';
            typingDiv.innerHTML = `
                <div class="message-bubble">
                    <div class="typing-indicator">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            `;
            typingDiv.id = 'typing-indicator';
            chatMessages.appendChild(typingDiv);
            this.smoothScrollToBottom(chatMessages);
            
            // Remove after response (will be removed on page reload)
        });
    }
    
    /**
     * Play sound notification for new messages
     */
    initSoundNotifications() {
        // Create subtle notification sound
        this.notificationSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGJ0fPAemkjBiR6yO7igEILFGS56+yoVxULUKXh8rlsIQU2jdXxxn0pBTGK0fHCfSkEMYvQ8cJ+KQYzhM/ywn4pBTCL0PHCgCkHMYrR8cB+KAUxi9Dxwn4pBDKK0PHCfikGM4jP8sJ+KQYyidDxwn4pBTCL0PHCgCkHMYrR8cB+KAUxi9Dxwn4oBS+L0fHBgCkGM4jP8sJ+KQYyidDxwn4pBTCL0PHCgCkHMYrR8cB+KAcqi9HxwYAqBjOHz/LCfikGMonR8cJ+KAUvi9HxwYApBzKK0fHBgSoGMojP8r9+KAYyidHxwX4pBTCL0fHBgCkHM4jP8sF+KgYyidHxwX4pBTCL0fHAfikFMYrQ8cF+KQUxitDxwn4pBjOEz/LBfisEMYrQ8r+AKgYyi9Dxv3',
);
        this.notificationSound.volume = 0.3;
    }
    
    /**
     * Play notification sound
     */
    playNotificationSound() {
        if (this.notificationSound) {
            this.notificationSound.currentTime = 0;
            this.notificationSound.play().catch(() => {
                // Sound play failed (user interaction required)
            });
        }
    }
    
    /**
     * Show toast notification
     */
    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = 'message-toast';
        
        const icon = type === 'success' ? 'check-circle' : 
                     type === 'error' ? 'exclamation-circle' : 
                     'info-circle';
        
        toast.innerHTML = `
            <i class="fa fa-${icon}" style="color: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(toast);
        
        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.add('hide');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    /**
     * Add confidence indicator to AI messages
     */
    addConfidenceIndicators() {
        const aiMessages = document.querySelectorAll('.message.ai_bot .message-bubble');
        aiMessages.forEach(bubble => {
            const confidence = Math.random(); // This should come from backend
            const level = confidence > 0.8 ? 'high' : confidence > 0.6 ? 'medium' : 'low';
            const badge = bubble.querySelector('.ai-badge');
            if (badge) {
                badge.innerHTML += ` <span class="ai-confidence ${level}">${Math.round(confidence * 100)}%</span>`;
            }
        });
    }
    
    /**
     * Format timestamps relative
     */
    formatRelativeTime() {
        const times = document.querySelectorAll('.message-time');
        times.forEach(timeEl => {
            const timestamp = timeEl.getAttribute('data-timestamp');
            if (timestamp) {
                const relative = this.getRelativeTime(new Date(timestamp));
                timeEl.textContent = relative;
            }
        });
    }
    
    /**
     * Get relative time string
     */
    getRelativeTime(date) {
        const now = new Date();
        const diff = now - date;
        const seconds = Math.floor(diff / 1000);
        const minutes = Math.floor(seconds / 60);
        const hours = Math.floor(minutes / 60);
        const days = Math.floor(hours / 24);
        
        if (seconds < 60) return 'Just now';
        if (minutes < 60) return `${minutes}m ago`;
        if (hours < 24) return `${hours}h ago`;
        if (days < 7) return `${days}d ago`;
        return date.toLocaleDateString();
    }
    
    /**
     * Add message actions (copy, delete, etc.)
     */
    addMessageActions() {
        const messages = document.querySelectorAll('.message');
        messages.forEach(message => {
            const bubble = message.querySelector('.message-bubble');
            if (!bubble) return;
            
            const actions = document.createElement('div');
            actions.className = 'message-actions';
            actions.innerHTML = `
                <button class="message-action-btn" title="Copy" onclick="navigator.clipboard.writeText(this.closest('.message-bubble').querySelector('div').textContent)">
                    <i class="fa fa-copy"></i>
                </button>
            `;
            bubble.style.position = 'relative';
            bubble.appendChild(actions);
        });
    }
}

// Initialize enhancements when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const enhancer = new MessagingEnhancer();
    
    // Add global reference for use in inline scripts
    window.messagingEnhancer = enhancer;
});

// Enhanced AJAX form submission with visual feedback
function enhancedMessageSubmit(formId, chatMessagesId) {
    const form = document.getElementById(formId);
    const chatMessages = document.getElementById(chatMessagesId);
    
    if (!form || !chatMessages) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const messageInput = form.querySelector('.chat-input');
        const submitBtn = form.querySelector('.chat-send-btn');
        const message = messageInput.value.trim();
        
        if (!message) return;
        
        // Disable inputs
        messageInput.disabled = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
        
        // Add message to UI immediately (optimistic update)
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message customer message-sending';
        messageDiv.innerHTML = `
            <div class="message-bubble">
                <div>${message.replace(/\n/g, '<br>')}</div>
                <div class="message-time">Sending...</div>
            </div>
        `;
        chatMessages.appendChild(messageDiv);
        
        if (window.messagingEnhancer) {
            window.messagingEnhancer.smoothScrollToBottom(chatMessages);
        }
        
        // Send via AJAX
        fetch(form.action, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams(new FormData(form))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update optimistic message
                messageDiv.classList.remove('message-sending');
                messageDiv.classList.add('message-sent');
                messageInput.value = '';
                
                // Show success feedback
                if (window.messagingEnhancer) {
                    window.messagingEnhancer.showToast('Message sent!', 'success');
                    window.messagingEnhancer.playNotificationSound();
                }
                
                // Reload to get AI response
                setTimeout(() => window.location.reload(), 1000);
            } else {
                throw new Error(data.error || 'Failed to send');
            }
        })
        .catch(error => {
            // Remove optimistic message
            messageDiv.remove();
            if (window.messagingEnhancer) {
                window.messagingEnhancer.showToast('Failed to send message', 'error');
            }
            console.error('Error:', error);
        })
        .finally(() => {
            messageInput.disabled = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-paper-plane"></i> Send';
            messageInput.focus();
        });
    });
}
