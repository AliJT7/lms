{{-- مساعد سُوار الذكي - AI Widget --}}
<div id="swar-ai-widget" class="no-print">
    {{-- Chat Window --}}
    <div id="ai-chat-window" class="ai-window d-none shadow-lg border border-border rounded-4 overflow-hidden">
        <div class="ai-header d-flex align-items-center justify-content-between p-3 bg-zinc-900 border-bottom border-border">
            <div class="d-flex align-items-center gap-2">
                <div class="ai-avatar bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">سُوار AI</h6>
                    <small class="text-success" style="font-size: 0.65rem;"><i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> متصل الآن</small>
                </div>
            </div>
            <button id="close-chat" class="btn btn-link p-0 text-muted"><i class="fas fa-times"></i></button>
        </div>

        <div id="ai-messages" class="ai-messages-container p-3 flex-grow-1 overflow-auto bg-zinc-950">
            <div class="ai-message bot mb-3">
                <div class="message-bubble p-2 px-3 rounded-3 small">
                    أهلاً بك! أنا مساعدك الذكي من سُوار. كيف يمكنني مساعدتك في تعلم دروسك اليوم؟
                </div>
            </div>
        </div>

        <div class="ai-footer p-3 bg-zinc-900 border-top border-border">
            <form id="ai-chat-form" class="d-flex gap-2">
                <input type="text" id="ai-input" class="form-control form-control-sm border-0 bg-zinc-800 text-white" placeholder="اسأل سُوار..." autocomplete="off">
                <button type="submit" class="btn btn-primary btn-sm px-3 rounded-3"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>

    {{-- Toggle Button --}}
    <button id="ai-toggle-btn" class="ai-trigger-btn shadow-lg border-0 rounded-circle d-flex align-items-center justify-content-center">
        <i class="fas fa-robot"></i>
        <span class="ai-notification-dot"></span>
    </button>
</div>

<style>
    .ai-trigger-btn {
        position: fixed;
        bottom: 25px;
        left: 25px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        color: #fff;
        font-size: 1.5rem;
        z-index: 1000;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .ai-trigger-btn:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
    }
    .ai-notification-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        background: #ef4444;
        border: 2px solid #fff;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .ai-window {
        position: fixed;
        bottom: 95px;
        left: 25px;
        width: 350px;
        height: 480px;
        background: rgba(9, 9, 11, 0.95);
        backdrop-filter: blur(20px);
        z-index: 1001;
        display: flex;
        flex-direction: column;
        transform-origin: bottom left;
    }

    .ai-messages-container {
        max-height: 350px;
        display: flex;
        flex-direction: column;
    }

    .message-bubble {
        max-width: 85%;
        line-height: 1.6;
        word-wrap: break-word;
    }

    .ai-message.bot .message-bubble {
        background: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        border-top-left-radius: 0 !important;
        align-self: flex-start;
    }

    .ai-message.user {
        align-self: flex-end;
        display: flex;
        justify-content: flex-end;
    }

    .ai-message.user .message-bubble {
        background: var(--accent);
        color: #fff;
        border-top-right-radius: 0 !important;
    }

    .bg-zinc-950 { background: #030712; }
    .bg-zinc-900 { background: #09090b; }
    .bg-zinc-800 { background: #18181b; }

    @keyframes pulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('ai-toggle-btn');
    const chatWindow = document.getElementById('ai-chat-window');
    const closeBtn = document.getElementById('close-chat');
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-input');
    const messagesContainer = document.getElementById('ai-messages');

    // Toggle Chat
    toggleBtn.addEventListener('click', () => {
        chatWindow.classList.toggle('d-none');
        if (!chatWindow.classList.contains('d-none')) {
            chatInput.focus();
            document.querySelector('.ai-notification-dot').style.display = 'none';
        }
    });

    closeBtn.addEventListener('click', () => chatWindow.classList.add('d-none'));

    // Handle Form Submit
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage(message, 'user');
        chatInput.value = '';

        // Add typing indicator
        const typingId = addTypingIndicator();

        try {
            const response = await fetch('{{ route("student.ai.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: message,
                    lesson_title: document.querySelector('h1')?.innerText || 'غير محدد',
                    subject_name: document.querySelector('.text-muted')?.innerText || 'عام'
                })
            });

            const data = await response.json();
            removeTypingIndicator(typingId);
            addMessage(data.reply, 'bot');

        } catch (error) {
            removeTypingIndicator(typingId);
            addMessage('عذراً، واجهت مشكلة في الاتصال بمساعد سُوار.', 'bot');
        }
    });

    function addMessage(text, type) {
        const div = document.createElement('div');
        div.className = `ai-message ${type} mb-3 animate-slide-up`;
        div.innerHTML = `<div class="message-bubble p-2 px-3 rounded-3 small">${text}</div>`;
        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function addTypingIndicator() {
        const id = 'typing-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'ai-message bot mb-3';
        div.innerHTML = `<div class="message-bubble p-2 px-3 rounded-3 small text-muted"><i class="fas fa-ellipsis-h fa-beat"></i> سُوار يكتب...</div>`;
        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        return id;
    }

    function removeTypingIndicator(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }
});
</script>
