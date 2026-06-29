(function() {
    // 1. Get the current script tag to extract configuration
    const currentScript = document.currentScript;
    const apiKey = currentScript.getAttribute('data-api-key');
    const apiHost = currentScript.getAttribute('data-host') || window.location.origin;

    if (!apiKey) {
        console.error("SimpleChat Widget Error: Missing data-api-key attribute on script tag.");
        return;
    }

    // 2. Manage Session UUID
    let sessionUuid = localStorage.getItem('simplechat_session_uuid');
    if (!sessionUuid) {
        sessionUuid = crypto.randomUUID ? crypto.randomUUID() : 'session-' + Math.random().toString(36).substring(2, 15);
        localStorage.setItem('simplechat_session_uuid', sessionUuid);
    }

    // 3. Inject Scoped CSS
    const css = `
        #sc-widget-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999999;
            font-family: system-ui, -apple-system, sans-serif;
        }
        #sc-launcher {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 50%;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: transform 0.2s ease;
            border: none;
        }
        #sc-launcher:hover {
            transform: scale(1.05);
        }
        #sc-chat-window {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 350px;
            height: 500px;
            max-height: calc(100vh - 100px);
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15);
            border: 1px solid #e2e8f0;
            display: none;
            flex-direction: column;
            overflow: hidden;
            transform-origin: bottom right;
            animation: sc-scale-up 0.2s ease-out;
        }
        @keyframes sc-scale-up {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        #sc-header {
            background: #1e40af;
            color: white;
            padding: 16px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        #sc-header-close {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 4px;
            opacity: 0.8;
        }
        #sc-header-close:hover { opacity: 1; }
        #sc-messages {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .sc-msg {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.4;
        }
        .sc-msg-user {
            align-self: flex-end;
            background: #3b82f6;
            color: white;
            border-bottom-right-radius: 4px;
        }
        .sc-msg-ai {
            align-self: flex-start;
            background: white;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            border-bottom-left-radius: 4px;
        }
        #sc-input-area {
            padding: 12px;
            background: white;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 8px;
        }
        #sc-input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        #sc-input:focus {
            border-color: #3b82f6;
        }
        #sc-send {
            background: #3b82f6;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
        }
        #sc-send:hover {
            background: #2563eb;
        }
        .sc-typing {
            display: flex;
            gap: 4px;
            padding: 12px 14px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            border-bottom-left-radius: 4px;
            align-self: flex-start;
            width: fit-content;
        }
        .sc-dot {
            width: 6px;
            height: 6px;
            background: #94a3b8;
            border-radius: 50%;
            animation: sc-bounce 1.4s infinite ease-in-out both;
        }
        .sc-dot:nth-child(1) { animation-delay: -0.32s; }
        .sc-dot:nth-child(2) { animation-delay: -0.16s; }
        @keyframes sc-bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
        @media (max-width: 480px) {
            #sc-chat-window {
                position: fixed;
                bottom: 0;
                right: 0;
                width: 100%;
                height: 100%;
                max-height: 100%;
                border-radius: 0;
            }
        }
    `;

    const styleEl = document.createElement('style');
    styleEl.textContent = css;
    document.head.appendChild(styleEl);

    // 4. Inject DOM Elements
    const container = document.createElement('div');
    container.id = 'sc-widget-container';

    container.innerHTML = `
        <div id="sc-chat-window">
            <div id="sc-header">
                <span>Customer Support</span>
                <button id="sc-header-close">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="sc-messages">
                <div class="sc-msg sc-msg-ai">Hi there! How can I help you today?</div>
            </div>
            <form id="sc-input-area">
                <input type="text" id="sc-input" placeholder="Type your message..." autocomplete="off">
                <button type="submit" id="sc-send">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </button>
            </form>
        </div>
        <button id="sc-launcher">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </button>
    `;

    document.body.appendChild(container);

    // 5. Logic
    const launcher = document.getElementById('sc-launcher');
    const chatWindow = document.getElementById('sc-chat-window');
    const closeBtn = document.getElementById('sc-header-close');
    const form = document.getElementById('sc-input-area');
    const input = document.getElementById('sc-input');
    const messagesEl = document.getElementById('sc-messages');

    let isOpen = false;

    function toggleChat() {
        isOpen = !isOpen;
        chatWindow.style.display = isOpen ? 'flex' : 'none';
        if (isOpen) input.focus();
    }

    launcher.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    function addMessage(text, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.className = \`sc-msg sc-msg-\${sender}\`;
        msgDiv.textContent = text;
        messagesEl.appendChild(msgDiv);
        scrollToBottom();
    }

    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'sc-typing';
        typingDiv.id = 'sc-typing-indicator';
        typingDiv.innerHTML = '<div class="sc-dot"></div><div class="sc-dot"></div><div class="sc-dot"></div>';
        messagesEl.appendChild(typingDiv);
        scrollToBottom();
    }

    function removeTyping() {
        const ind = document.getElementById('sc-typing-indicator');
        if (ind) ind.remove();
    }

    function scrollToBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function getDeviceInfo() {
        const userAgent = navigator.userAgent;
        const width = window.innerWidth;
        if (/android/i.test(userAgent)) return 'Android Mobile';
        if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) return 'iOS Mobile';
        if (width < 768) return 'Mobile Web';
        return 'Desktop Web';
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user');
        input.value = '';
        showTyping();

        try {
            const response = await fetch(\`\${apiHost}/api/v1/chat\`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    api_key: apiKey,
                    session_uuid: sessionUuid,
                    message: text,
                    device_info: getDeviceInfo()
                })
            });

            const data = await response.json();
            removeTyping();
            
            if (response.ok) {
                addMessage(data.reply, 'ai');
            } else {
                addMessage(data.message || 'Error communicating with AI.', 'ai');
            }
        } catch (error) {
            removeTyping();
            addMessage('Network error. Please try again later.', 'ai');
        }
    });
})();
