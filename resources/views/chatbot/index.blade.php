<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Vehicle Diagnostic Assistant - BreakdownHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; }
        .chat-container {
            max-width: 900px;
            margin: 24px auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(0,0,0,0.1);
            background: #fff;
        }
        .chat-box {
            height: 450px;
            overflow-y: auto;
            padding: 20px;
            background-color: #f8fafc;
        }
        .msg-bubble {
            max-width: 78%;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 14px;
            line-height: 1.55;
            font-size: 0.95rem;
            white-space: pre-line;
        }
        .msg-user {
            background-color: #c81e1e;
            color: #fff;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }
        .msg-ai {
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            margin-right: auto;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .quick-chip {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-chip:hover {
            background: #c81e1e;
            color: #fff;
            border-color: #c81e1e;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <span class="text-danger">BREAKDOWN</span>HELP
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('troubleshoot.index') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-tools me-1"></i> Self-Fix Guides
            </a>
            <a href="{{ route('requests.create') }}" class="btn btn-danger btn-sm fw-bold">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Request Mechanic
            </a>
        </div>
    </div>
</nav>

<div class="container px-2">
    <div class="chat-container">
        <!-- Header -->
        <div class="bg-dark text-white p-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom border-danger border-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="bi bi-robot fs-4 text-white"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">AI Vehicle Diagnostic Assistant</h5>
                    <small class="text-secondary">Interactive Step-by-Step Troubleshooting & Warning Light Helper</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <select id="vehicleCategory" class="form-select form-select-sm fw-bold bg-light text-dark" style="width: 150px;">
                    <option value="Bike" {{ ($selectedGuide && $selectedGuide->vehicle_category === 'Bike') ? 'selected' : '' }}>🏍️ Bike</option>
                    <option value="Three-Wheeler" {{ ($selectedGuide && $selectedGuide->vehicle_category === 'Three-Wheeler') ? 'selected' : '' }}>🛺 Three-Wheeler</option>
                    <option value="Car" {{ (!$selectedGuide || $selectedGuide->vehicle_category === 'Car') ? 'selected' : '' }}>🚗 Car / Van</option>
                    <option value="Lorry" {{ ($selectedGuide && $selectedGuide->vehicle_category === 'Lorry') ? 'selected' : '' }}>🚛 Lorry</option>
                </select>

                <form action="{{ route('chatbot.reset') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm text-white" title="Start New Diagnosis">
                        <i class="bi bi-arrow-clockwise"></i> New Chat
                    </button>
                </form>
            </div>
        </div>

        <!-- Chat Messages Area -->
        <div class="chat-box" id="chatBox">
            <!-- Initial Greeting -->
            <div class="msg-bubble msg-ai">
                <strong>👋 Hello! I'm your BreakdownHelp AI Mechanic.</strong><br>
                Tell me what happened to your vehicle, or if you tried a troubleshoot guide and aren't sure whether you did it right.<br><br>
                <em>I'll ask you a few quick questions (like dashboard warning lights, heat, or smoke) to help find the safest solution!</em>
            </div>

            @foreach ($messages as $msg)
                <div class="msg-bubble {{ $msg->sender === 'user' ? 'msg-user' : 'msg-ai' }}">
                    {{ $msg->message }}
                    @if ($msg->sender === 'ai' && $msg->needs_mechanic)
                        <div class="mt-2 pt-2 border-top">
                            <a href="{{ route('requests.create') }}" class="btn btn-danger btn-sm fw-bold">
                                🚨 Call Nearby Mechanic / Tow Now →
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Beginner Quick-Prompt Chips -->
        <div class="px-3 py-2 bg-white border-top d-flex flex-wrap gap-2 align-items-center">
            <small class="text-muted fw-bold me-1">Quick Prompts:</small>
            <button type="button" class="quick-chip" onclick="sendQuickPrompt('Red warning light is glowing on my dashboard and vehicle stopped.')">🚨 Red Dashboard Light</button>
            <button type="button" class="quick-chip" onclick="sendQuickPrompt('Engine feels overheated and steam/smoke is coming out.')">🌡️ Engine Overheating</button>
            <button type="button" class="quick-chip" onclick="sendQuickPrompt('I tried the self-fix troubleshoot guide steps, but my vehicle still will not start.')">🔧 Verify My Self-Fix Steps</button>
            <button type="button" class="quick-chip" onclick="sendQuickPrompt('Vehicle suddenly stopped while driving and will not crank.')">⚡ Sudden Breakdown</button>
        </div>

        <!-- Input Form -->
        <div class="p-3 bg-white border-top">
            <form id="chatForm" class="d-flex gap-2">
                <input type="hidden" id="sessionToken" value="{{ $sessionToken }}">
                <input type="text" id="userMessage" class="form-control"
                       value="{{ $selectedGuide ? 'I tried the guide "' . $selectedGuide->title . '" for my ' . $selectedGuide->vehicle_category . ', can you check if I did the steps right?' : '' }}"
                       placeholder="Describe what happened (e.g., red light on dashboard, smoke, won't start)..." required autocomplete="off">
                <button type="submit" id="sendBtn" class="btn btn-danger fw-bold px-4">
                    Send <i class="bi bi-send-fill ms-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const chatBox = document.getElementById('chatBox');
const chatForm = document.getElementById('chatForm');
const userInput = document.getElementById('userMessage');
const sendBtn = document.getElementById('sendBtn');

function scrollToBottom() {
    chatBox.scrollTop = chatBox.scrollHeight;
}
scrollToBottom();

function appendBubble(text, sender, needsMechanic = false) {
    const div = document.createElement('div');
    div.className = 'msg-bubble ' + (sender === 'user' ? 'msg-user' : 'msg-ai');
    div.textContent = text;

    if (sender === 'ai' && needsMechanic) {
        const actionDiv = document.createElement('div');
        actionDiv.className = 'mt-2 pt-2 border-top';
        actionDiv.innerHTML = `<a href="{{ route('requests.create') }}" class="btn btn-danger btn-sm fw-bold">🚨 Call Nearby Mechanic / Tow Now →</a>`;
        div.appendChild(actionDiv);
    }

    chatBox.appendChild(div);
    scrollToBottom();
}

function sendQuickPrompt(promptText) {
    userInput.value = promptText;
    chatForm.dispatchEvent(new Event('submit'));
}

chatForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    const message = userInput.value.trim();
    if (!message) return;

    const vehicleCategory = document.getElementById('vehicleCategory').value;
    const sessionToken = document.getElementById('sessionToken').value;

    appendBubble(message, 'user');
    userInput.value = '';
    sendBtn.disabled = true;

    // Typing indicator
    const typingDiv = document.createElement('div');
    typingDiv.className = 'msg-bubble msg-ai text-muted fst-italic';
    typingDiv.id = 'typingIndicator';
    typingDiv.textContent = 'AI Mechanic is analyzing your symptoms...';
    chatBox.appendChild(typingDiv);
    scrollToBottom();

    try {
        const response = await fetch("{{ route('chatbot.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                message: message,
                vehicle_category: vehicleCategory,
                session_token: sessionToken
            })
        });

        const data = await response.json();
        document.getElementById('typingIndicator')?.remove();

        if (data.status === 'success') {
            appendBubble(data.reply, 'ai', data.needs_mechanic);
        } else {
            appendBubble('Sorry, something went wrong. Please try again.', 'ai');
        }
    } catch (error) {
        document.getElementById('typingIndicator')?.remove();
        appendBubble('Network error. Please check your connection or request a nearby mechanic.', 'ai', true);
    } finally {
        sendBtn.disabled = false;
        userInput.focus();
    }
});
</script>

</body>
</html>