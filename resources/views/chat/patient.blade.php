<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat Médico - {{ $chatRoom->patient->name }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .chat-container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .chat-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .chat-status {
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }
        
        .status-waiting {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-active {
            background: #d1edff;
            color: #0c5460;
        }
        
        .status-ended {
            background: #f8d7da;
            color: #721c24;
        }
        
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 15px;
            display: flex;
        }
        
        .message.patient {
            justify-content: flex-end;
        }
        
        .message.staff {
            justify-content: flex-start;
        }
        
        .message.system {
            justify-content: center;
        }
        
        .message-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            word-wrap: break-word;
        }
        
        .message.patient .message-bubble {
            background: #007bff;
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .message.staff .message-bubble {
            background: #28a745;
            color: white;
            border-bottom-left-radius: 4px;
        }
        
        .message.system .message-bubble {
            background: #6c757d;
            color: white;
            font-style: italic;
            font-size: 0.9em;
        }
        
        .message-time {
            font-size: 0.75em;
            opacity: 0.7;
            margin-top: 4px;
        }
        
        .chat-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #dee2e6;
        }
        
        .patient-info {
            background: rgba(255,255,255,0.1);
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .typing-indicator {
            display: none;
            padding: 10px 20px;
            font-style: italic;
            color: #6c757d;
        }
        
        .connection-status {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            z-index: 1000;
        }
        
        .connected {
            background: #28a745;
            color: white;
        }
        
        .disconnected {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="connection-status connected" id="connectionStatus">
        <i class="fas fa-circle"></i> Conectado
    </div>

    <div class="chat-container">
        <!-- Chat Header -->
        <div class="chat-header">
            <h4><i class="fas fa-comments me-2"></i>Chat Médico</h4>
            <div class="patient-info">
                <strong>Paciente:</strong> {{ $chatRoom->patient->name }}<br>
                <small>Documento: {{ $chatRoom->patient->document_number }}</small>
            </div>
        </div>

        <!-- Chat Status -->
        <div class="chat-status status-{{ $chatRoom->status }}">
            @switch($chatRoom->status)
                @case('waiting')
                    <i class="fas fa-clock me-2"></i>
                    Aguardando profissional de saúde... Por favor, aguarde.
                    @break
                @case('active')
                    <i class="fas fa-user-md me-2"></i>
                    Conectado com {{ $chatRoom->medicalStaff->name }} ({{ ucfirst($chatRoom->medicalStaff->role) }})
                    @break
                @case('ended')
                    <i class="fas fa-check-circle me-2"></i>
                    Conversa finalizada. Obrigado por utilizar o nosso serviço.
                    @break
            @endswitch
        </div>

        <!-- Messages Area -->
        <div class="chat-messages" id="chatMessages">
            @foreach($chatRoom->messages as $message)
                <div class="message {{ $message->sender_type }}">
                    <div class="message-bubble">
                        {{ $message->message }}
                        <div class="message-time">{{ $message->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="typing-indicator" id="typingIndicator">
            <i class="fas fa-ellipsis-h"></i> Profissional está digitando...
        </div>

        <!-- Message Input -->
        @if($chatRoom->status !== 'ended')
        <div class="chat-input">
            <form id="messageForm">
                <div class="input-group">
                    <input type="text" class="form-control" id="messageInput" 
                           placeholder="Digite sua mensagem..." maxlength="1000" required>
                    <button class="btn btn-primary" type="submit" id="sendButton">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
            <small class="text-muted mt-2 d-block">
                <i class="fas fa-info-circle"></i> 
                Descreva seus sintomas ou dúvidas. Um profissional irá responder em breve.
            </small>
        </div>
        @endif
    </div>

    <!-- Emergency Button -->
    @if($chatRoom->status !== 'ended')
    <div class="text-center mt-3">
        <button class="btn btn-danger btn-lg" onclick="reportEmergency()">
            <i class="fas fa-exclamation-triangle me-2"></i>
            EMERGÊNCIA
        </button>
    </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const chatRoomId = {{ $chatRoom->id }};
        const chatToken = '{{ $chatRoom->session_token }}';
        let lastMessageId = {{ $chatRoom->messages->last()->id ?? 0 }};
        let isTyping = false;
        
        // Auto-refresh messages
        setInterval(loadNewMessages, 2000);
        
        // Form submission
        document.getElementById('messageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
        
        // Enter key to send
        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            
            if (!message) return;
            
            const sendButton = document.getElementById('sendButton');
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            fetch(`/chat/${chatRoomId}/send`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: message,
                    sender_type: 'patient'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageInput.value = '';
                    addMessageToChat(data.message);
                    scrollToBottom();
                } else {
                    alert('Erro ao enviar mensagem');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro de conexão');
            })
            .finally(() => {
                sendButton.disabled = false;
                sendButton.innerHTML = '<i class="fas fa-paper-plane"></i>';
            });
        }
        
        function loadNewMessages() {
            fetch(`/chat/${chatRoomId}/messages`)
            .then(response => response.json())
            .then(data => {
                const newMessages = data.messages.filter(msg => msg.id > lastMessageId);
                newMessages.forEach(message => {
                    addMessageToChat(message);
                    lastMessageId = Math.max(lastMessageId, message.id);
                });
                
                if (newMessages.length > 0) {
                    scrollToBottom();
                }
                
                updateConnectionStatus(true);
            })
            .catch(error => {
                console.error('Error loading messages:', error);
                updateConnectionStatus(false);
            });
        }
        
        function addMessageToChat(message) {
            const messagesContainer = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${message.sender_type}`;
            
            messageDiv.innerHTML = `
                <div class="message-bubble">
                    ${message.message}
                    <div class="message-time">${message.created_at}</div>
                </div>
            `;
            
            messagesContainer.appendChild(messageDiv);
        }
        
        function scrollToBottom() {
            const messagesContainer = document.getElementById('chatMessages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
        
        function updateConnectionStatus(connected) {
            const status = document.getElementById('connectionStatus');
            if (connected) {
                status.className = 'connection-status connected';
                status.innerHTML = '<i class="fas fa-circle"></i> Conectado';
            } else {
                status.className = 'connection-status disconnected';
                status.innerHTML = '<i class="fas fa-circle"></i> Desconectado';
            }
        }
        
        function reportEmergency() {
            if (confirm('Confirma que se trata de uma EMERGÊNCIA MÉDICA?')) {
                fetch('/emergency/report', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        patient_id: {{ $chatRoom->patient_id }},
                        emergency_type: 'chat_emergency',
                        description: 'Emergência reportada via chat QR'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('EMERGÊNCIA REPORTADA! Equipa médica foi notificada.');
                    }
                });
            }
        }
        
        // Auto-scroll to bottom on load
        window.addEventListener('load', scrollToBottom);
    </script>
</body>
</html>
