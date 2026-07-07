document.addEventListener('DOMContentLoaded', function () {
    const fab        = document.getElementById('chatFab');
    const win        = document.getElementById('chatWindow');
    const closeBtn   = document.getElementById('chatClose');
    const input      = document.getElementById('chatInput');
    const sendBtn    = document.getElementById('chatSend');
    const messages   = document.getElementById('chatMessages');

    if (!fab) return;

    fab.addEventListener('click', () => {
        win.classList.toggle('open');
        if (win.classList.contains('open')) input.focus();
    });

    closeBtn.addEventListener('click', () => {
        win.classList.remove('open');
    });

    function addMessage(text, sender) {
        const div = document.createElement('div');
        div.className = 'chat-msg chat-msg-' + sender;
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function addTyping() {
        const div = document.createElement('div');
        div.className = 'chat-msg chat-msg-bot chat-typing';
        div.id = 'typingIndicator';
        div.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function removeTyping() {
        const el = document.getElementById('typingIndicator');
        if (el) el.remove();
    }

    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user');
        input.value = '';
        addTyping();

        try {
            const res = await fetch('/fitquest/ai/chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            removeTyping();
            addMessage(data.reply, 'bot');
        } catch (err) {
            removeTyping();
            addMessage('エラーが発生しました。', 'bot');
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
});