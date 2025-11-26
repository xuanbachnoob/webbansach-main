
<div id="chatbox-container">
    <!-- Chat Toggle Button -->
    <button id="chat-toggle" class="chat-toggle">
        <i class="fas fa-comment-dots"></i>
    </button>

    <!-- Chat Window -->
    <div id="chat-window" class="chat-window">
        <div class="chat-header">
            <div class="chat-header-info">
                <i class="fas fa-robot"></i>
                <div>
                    <h5>Trợ lý AI</h5>
                    <span class="status">Online</span>
                </div>
            </div>
            <button id="chat-close" class="chat-close-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="chat-messages" class="chat-messages">
            <div class="message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    Xin chào! Tôi là trợ lý ảo. Tôi có thể giúp gì cho bạn?
                </div>
            </div>
        </div>

        <div class="chat-input-container">
            <input type="text" 
                   id="chat-input" 
                   class="chat-input" 
                   placeholder="Nhập tin nhắn..."
                   maxlength="500">
            <button id="chat-send" class="chat-send-btn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
#chatbox-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
}

.chat-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
    transition: all 0.3s;
}

.chat-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
}

.chat-window {
    display: none;
    flex-direction: column;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    position: absolute;
    bottom: 80px;
    right: 0;
}

.chat-window.active {
    display: flex;
}

.chat-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-header-info i {
    font-size: 32px;
}

.chat-header-info h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
}

.status {
    font-size: 12px;
    opacity: 0.9;
}

.chat-close-btn {
    background: none;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
    padding: 5px;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f7fafc;
}

.message {
    display: flex;
    gap: 12px;
    margin-bottom: 16px;
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.message-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.bot-message .message-avatar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.user-message {
    flex-direction: row-reverse;
}

.user-message .message-avatar {
    background: #e2e8f0;
    color: #4a5568;
}

.message-content {
    background: white;
    padding: 12px 16px;
    border-radius: 12px;
    max-width: 70%;
    word-wrap: break-word;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.typing-indicator {
    display: flex;
    gap: 4px;
    padding: 12px 16px;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #cbd5e0;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

.chat-input-container {
    display: flex;
    padding: 16px;
    background: white;
    border-top: 1px solid #e2e8f0;
    gap: 12px;
}

.chat-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 24px;
    font-size: 14px;
    outline: none;
    transition: all 0.3s;
}

.chat-input:focus {
    border-color: #667eea;
}

.chat-send-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.chat-send-btn:hover {
    transform: scale(1.1);
}

.chat-send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 576px) {
    .chat-window {
        width: calc(100vw - 40px);
        height: calc(100vh - 100px);
        bottom: 80px;
    }
}
</style>

<script>
$(document).ready(function() {
    const chatToggle = $('#chat-toggle');
    const chatWindow = $('#chat-window');
    const chatClose = $('#chat-close');
    const chatInput = $('#chat-input');
    const chatSend = $('#chat-send');
    const chatMessages = $('#chat-messages');

    // Toggle chat window
    chatToggle.click(function() {
        chatWindow.toggleClass('active');
        if (chatWindow.hasClass('active')) {
            chatInput.focus();
        }
    });

    chatClose.click(function() {
        chatWindow.removeClass('active');
    });

    // Send message
    function sendMessage() {
        const message = chatInput.val().trim();
        if (!message) return;

        // Add user message
        appendMessage(message, 'user');
        chatInput.val('');

        // Show typing indicator
        showTypingIndicator();

        // Send to server
        $.ajax({
            url: '<?php echo e(route("chat.send")); ?>',
            method: 'POST',
            data: {
                message: message,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            success: function(response) {
                hideTypingIndicator();
                if (response.success) {
                    appendMessage(response.message, 'bot');
                }
            },
            error: function() {
                hideTypingIndicator();
                appendMessage('Xin lỗi, có lỗi xảy ra. Vui lòng thử lại.', 'bot');
            }
        });
    }

    chatSend.click(sendMessage);
    chatInput.keypress(function(e) {
        if (e.which === 13) {
            sendMessage();
        }
    });

    function appendMessage(text, type) {
        const messageHtml = `
            <div class="message ${type}-message">
                <div class="message-avatar">
                    <i class="fas fa-${type === 'bot' ? 'robot' : 'user'}"></i>
                </div>
                <div class="message-content">${text}</div>
            </div>
        `;
        chatMessages.append(messageHtml);
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    }

    function showTypingIndicator() {
        const typingHtml = `
            <div class="message bot-message typing-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content typing-indicator">
                    <span></span><span></span><span></span>
                </div>
            </div>
        `;
        chatMessages.append(typingHtml);
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    }

    function hideTypingIndicator() {
        $('.typing-message').remove();
    }
});
</script><?php /**PATH C:\xampp\htdocs\webbansach-main\resources\views/components/chatbox.blade.php ENDPATH**/ ?>