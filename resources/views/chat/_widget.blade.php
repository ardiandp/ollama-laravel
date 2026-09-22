<div class="chat-widget" id="chatWidget">
    <button type="button" class="chat-launcher" id="chatToggle" aria-expanded="false" aria-controls="chatPanel">
        <span id="chatToggleLabel">Chat</span>
    </button>

    <div class="chat-panel" id="chatPanel" hidden>
        <header class="chat-header">
            <div>
                <strong>ABC AI Assistant</strong>
            </div>
            <button type="button" class="chat-close" id="chatClose" aria-label="Tutup">&times;</button>
        </header>

        <main class="chat-messages" id="chatMessages" aria-live="polite"></main>
        <div class="chat-error" id="chatError" hidden></div>

        <footer class="chat-footer">
            <textarea id="chatInput" rows="1" placeholder="Tulis pertanyaan Anda..." maxlength="2000"></textarea>
            <button type="button" id="chatSend">Kirim</button>
        </footer>
    </div>
</div>

<style>
    .chat-widget {
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 1000;
    }

    .chat-launcher {
        right: 0;
        bottom: 0;
        position: absolute;
        padding: 0 20px;
        height: 54px;
        border: none;
        border-radius: 999px;
        background: #2563eb;
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
        transition: transform 0.15s ease, background 0.15s ease;
    }

    .chat-launcher:hover {
        background: #1d4ed8;
    }

    .chat-launcher.open {
        background: #1f2937;
    }

    .chat-panel {
        display: flex;
        flex-direction: column;
        width: 350px;
        max-width: calc(100vw - 36px);
        height: 480px;
        max-height: calc(100vh - 90px);
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.22);
        border: 1px solid #e5e7eb;
    }

    .chat-panel[hidden] {
        display: none;
    }

    .chat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        background: #1f2937;
        color: #ffffff;
    }

    .chat-header strong {
        font-size: 15px;
    }

    .chat-close {
        border: none;
        background: transparent;
        color: #9ca3af;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .chat-close:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.1);
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f9fafb;
    }

    .chat-bubble {
        display: flex;
    }

    .chat-bubble.user {
        justify-content: flex-end;
    }

    .chat-bubble.assistant {
        justify-content: flex-start;
    }

    .chat-bubble p {
        max-width: 82%;
        margin: 0;
        padding: 9px 12px;
        border-radius: 13px;
        line-height: 1.45;
        font-size: 14px;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .chat-bubble.user p {
        background: #2563eb;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .chat-bubble.assistant p {
        background: #e5e7eb;
        color: #111827;
        border-bottom-left-radius: 4px;
    }

    .chat-bubble.loading p::after {
        content: "";
        display: inline-block;
        width: 6px;
        height: 6px;
        margin-left: 6px;
        border-radius: 50%;
        background: #6b7280;
        animation: chat-blink 1s infinite alternate;
    }

    @keyframes chat-blink {
        from { opacity: 0.2; }
        to { opacity: 1; }
    }

    .chat-error {
        margin: 0 12px 6px;
        padding: 8px 12px;
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 8px;
        font-size: 13px;
    }

    .chat-error[hidden] {
        display: none;
    }

    .chat-footer {
        display: flex;
        gap: 8px;
        padding: 12px;
        border-top: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .chat-footer textarea {
        flex: 1;
        resize: none;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        font: inherit;
        font-size: 14px;
        line-height: 1.4;
        max-height: 72px;
    }

    .chat-footer textarea:focus {
        outline: none;
        border-color: #2563eb;
    }

    .chat-footer button {
        padding: 8px 14px;
        border: none;
        border-radius: 9px;
        background: #2563eb;
        color: #ffffff;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        align-self: flex-end;
    }

    .chat-footer button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>

<script>
    (function () {
        const sessionKey = 'abc_ai_session_id';
        const panel = document.getElementById('chatPanel');
        const toggle = document.getElementById('chatToggle');
        const toggleLabel = document.getElementById('chatToggleLabel');
        const close = document.getElementById('chatClose');
        const messagesEl = document.getElementById('chatMessages');
        const inputEl = document.getElementById('chatInput');
        const sendEl = document.getElementById('chatSend');
        const errorEl = document.getElementById('chatError');

        let sessionId = localStorage.getItem(sessionKey) || null;
        let busy = false;

        function scrollToBottom() {
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function addMessage(role, text) {
            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble ' + role;

            const paragraph = document.createElement('p');
            paragraph.textContent = text;

            bubble.appendChild(paragraph);
            messagesEl.appendChild(bubble);
            scrollToBottom();

            return bubble;
        }

        function setError(message) {
            errorEl.hidden = !message;
            errorEl.textContent = message || '';
        }

        function openPanel() {
            panel.hidden = false;
            toggle.classList.add('open');
            toggleLabel.textContent = '\u00d7';
            toggle.setAttribute('aria-expanded', 'true');

            if (messagesEl.children.length === 0) {
                addMessage('assistant', 'Halo! Selamat datang di Toko ABC. Ada yang bisa kami bantu?');
            }

            inputEl.focus();
        }

        function closePanel() {
            panel.hidden = true;
            toggle.classList.remove('open');
            toggleLabel.textContent = 'Chat';
            toggle.setAttribute('aria-expanded', 'false');
        }

        async function send() {
            if (busy) {
                return;
            }

            const message = inputEl.value.trim();

            if (!message) {
                return;
            }

            busy = true;
            sendEl.disabled = true;
            inputEl.disabled = true;
            setError(null);

            addMessage('user', message);
            inputEl.value = '';

            const loading = addMessage('assistant', '');
            loading.classList.add('loading');

            try {
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        message: message,
                        session_id: sessionId,
                    }),
                });

                const data = await response.json().catch(() => null);

                if (!response.ok || !data || data.success !== true) {
                    throw new Error((data && data.message) || 'Terjadi kesalahan.');
                }

                sessionId = data.session_id;
                localStorage.setItem(sessionKey, sessionId);

                loading.classList.remove('loading');
                loading.querySelector('p').textContent = data.answer;
            } catch (error) {
                loading.remove();
                setError(error instanceof Error ? error.message : 'Terjadi kesalahan.');
            } finally {
                busy = false;
                sendEl.disabled = false;
                inputEl.disabled = false;
                inputEl.focus();
                scrollToBottom();
            }
        }

        toggle.addEventListener('click', function () {
            if (panel.hidden) {
                openPanel();
            } else {
                closePanel();
            }
        });

        close.addEventListener('click', closePanel);

        sendEl.addEventListener('click', send);

        inputEl.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                send();
            }
        });
    })();
</script>