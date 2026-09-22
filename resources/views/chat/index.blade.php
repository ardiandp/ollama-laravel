<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ABC AI Assistant</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .app {
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
        }

        header {
            padding: 16px 20px;
            background: #1f2937;
            color: #ffffff;
        }

        header h1 {
            margin: 0;
            font-size: 20px;
        }

        header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #9ca3af;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .message {
            display: flex;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.assistant {
            justify-content: flex-start;
        }

        .message p {
            max-width: 75%;
            margin: 0;
            padding: 10px 14px;
            border-radius: 14px;
            line-height: 1.5;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .message.user p {
            background: #2563eb;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }

        .message.assistant p {
            background: #e5e7eb;
            color: #111827;
            border-bottom-left-radius: 4px;
        }

        .message.loading p::after {
            content: "";
            display: inline-block;
            width: 6px;
            height: 6px;
            margin-left: 6px;
            border-radius: 50%;
            background: #6b7280;
            animation: blink 1s infinite alternate;
        }

        @keyframes blink {
            from { opacity: 0.2; }
            to { opacity: 1; }
        }

        .error {
            margin: 0 20px 8px;
            padding: 10px 14px;
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-size: 14px;
        }

        footer {
            display: flex;
            gap: 10px;
            padding: 16px 20px;
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
        }

        textarea {
            flex: 1;
            resize: none;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font: inherit;
            line-height: 1.4;
        }

        textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="app">
        <header>
            <h1>ABC AI Assistant</h1>
            <p>Powered by Laravel + Ollama + Qwen</p>
        </header>

        <main id="messages" class="messages" aria-live="polite"></main>

        <div id="error" class="error" hidden></div>

        <footer>
            <textarea id="input" rows="2" placeholder="Tulis pertanyaan Anda..." maxlength="2000"></textarea>
            <button id="send" type="button">Kirim</button>
        </footer>
    </div>

    <script>
        (function () {
            const sessionKey = 'abc_ai_session_id';
            const messagesEl = document.getElementById('messages');
            const inputEl = document.getElementById('input');
            const sendEl = document.getElementById('send');
            const errorEl = document.getElementById('error');

            let sessionId = localStorage.getItem(sessionKey) || null;
            let busy = false;

            function scrollToBottom() {
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }

            function addMessage(role, text) {
                const bubble = document.createElement('div');
                bubble.className = 'message ' + role;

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

            sendEl.addEventListener('click', send);

            inputEl.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    send();
                }
            });
        })();
    </script>
</body>
</html>