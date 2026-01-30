@extends('layouts.app')

@section('title', 'Chat com Paciente')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-comments me-2"></i>
                            Chat com {{ $chatRoom->patient->name }}
                        </h5>
                        <small>{{ $chatRoom->patient->document_number }} | Prioridade: {{ ucfirst($chatRoom->priority) }}</small>
                    </div>
                    <div>
                        <span class="badge bg-{{ $chatRoom->status === 'active' ? 'success' : 'warning' }}">
                            {{ ucfirst($chatRoom->status) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <!-- Patient Info -->
                <div class="bg-light p-3 border-bottom">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Paciente:</strong> {{ $chatRoom->patient->name }}<br>
                            <strong>Idade:</strong> {{ $chatRoom->patient->age }} anos<br>
                            <strong>Documento:</strong> {{ $chatRoom->patient->document_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>Assunto:</strong> {{ $chatRoom->subject }}<br>
                            <strong>Iniciado:</strong> {{ $chatRoom->created_at->format('d/m/Y H:i') }}<br>
                            @if($chatRoom->patient->allergies)
                                <strong>Alergias:</strong> 
                                @foreach($chatRoom->patient->allergies as $allergy)
                                    <span class="badge bg-danger me-1">{{ $allergy }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                <div class="chat-messages" id="chatMessages" style="height: 400px; overflow-y: auto; padding: 20px;">
                    @foreach($chatRoom->messages as $message)
                        <div class="message mb-3 d-flex {{ $message->sender_type === 'staff' ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="message-content" style="max-width: 70%;">
                                <div class="message-bubble p-3 rounded {{ $message->sender_type === 'staff' ? 'bg-primary text-white' : ($message->message_type === 'system' ? 'bg-secondary text-white' : 'bg-light') }}">
                                    @if($message->message_type === 'system')
                                        <em><i class="fas fa-info-circle me-1"></i>{{ $message->message }}</em>
                                    @else
                                        <strong>{{ $message->sender_name }}:</strong><br>
                                        {{ $message->message }}
                                    @endif
                                </div>
                                <small class="text-muted">{{ $message->created_at->format('H:i') }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Typing Indicator -->
                <div class="typing-indicator px-3 py-2 text-muted" id="typingIndicator" style="display: none;">
                    <i class="fas fa-ellipsis-h"></i> Paciente está digitando...
                </div>
            </div>

            @if($chatRoom->status === 'active')
            <div class="card-footer">
                <!-- Quick Responses -->
                <div class="mb-3">
                    <small class="text-muted">Respostas rápidas:</small><br>
                    <button class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="insertQuickResponse('Olá! Como posso ajudá-lo hoje?')">Saudação</button>
                    <button class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="insertQuickResponse('Pode descrever melhor os seus sintomas?')">Sintomas</button>
                    <button class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="insertQuickResponse('Vou verificar o seu histórico médico.')">Histórico</button>
                    <button class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="insertQuickResponse('Recomendo que venha ao hospital para uma consulta presencial.')">Consulta</button>
                </div>

                <!-- Message Input -->
                <form id="messageForm">
                    <div class="input-group">
                        <textarea class="form-control" id="messageInput" rows="2" 
                                placeholder="Digite sua resposta..." maxlength="1000" required></textarea>
                        <button class="btn btn-primary" type="submit" id="sendButton">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>

                <!-- Actions -->
                <div class="d-flex justify-content-between mt-3">
                    <div>
                        <a href="{{ route('patients.show', $chatRoom->patient) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-user-injured me-1"></i> Ver Paciente
                        </a>
                        <button class="btn btn-sm btn-warning" onclick="transferChat()">
                            <i class="fas fa-exchange-alt me-1"></i> Transferir
                        </button>
                    </div>
                    <button class="btn btn-sm btn-danger" onclick="endChat()">
                        <i class="fas fa-times me-1"></i> Finalizar Chat
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transferir Chat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="transferTo" class="form-label">Transferir para:</label>
                    <select class="form-select" id="transferTo">
                        <option value="">Selecionar profissional...</option>
                        @foreach(\App\Models\User::whereIn('role', ['doctor', 'nurse'])->where('is_active', true)->get() as $staff)
                            @if($staff->id !== auth()->id())
                                <option value="{{ $staff->id }}">{{ $staff->name }} ({{ ucfirst($staff->role) }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="transferReason" class="form-label">Motivo da transferência:</label>
                    <textarea class="form-control" id="transferReason" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmTransfer()">Transferir</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const chatRoomId = {{ $chatRoom->id }};
    let lastMessageId = {{ $chatRoom->messages->last()->id ?? 0 }};
    
    // Auto-refresh messages
    setInterval(loadNewMessages, 2000);
    
    // Form submission
    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage();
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
                sender_type: 'staff'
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
        })
        .catch(error => console.error('Error loading messages:', error));
    }
    
    function addMessageToChat(message) {
        const messagesContainer = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `message mb-3 d-flex ${message.sender_type === 'staff' ? 'justify-content-end' : 'justify-content-start'}`;
        
        const bubbleClass = message.sender_type === 'staff' ? 'bg-primary text-white' : 
                           message.message_type === 'system' ? 'bg-secondary text-white' : 'bg-light';
        
        messageDiv.innerHTML = `
            <div class="message-content" style="max-width: 70%;">
                <div class="message-bubble p-3 rounded ${bubbleClass}">
                    ${message.message_type === 'system' ? 
                        `<em><i class="fas fa-info-circle me-1"></i>${message.message}</em>` :
                        `<strong>${message.sender_name}:</strong><br>${message.message}`
                    }
                </div>
                <small class="text-muted">${message.created_at}</small>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
    }
    
    function scrollToBottom() {
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    function insertQuickResponse(text) {
        document.getElementById('messageInput').value = text;
        document.getElementById('messageInput').focus();
    }
    
    function endChat() {
        if (confirm('Tem certeza que deseja finalizar este chat?')) {
            fetch(`/chat/${chatRoomId}/end`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Chat finalizado com sucesso!');
                    window.location.href = '{{ route("chat.staff-dashboard") }}';
                }
            });
        }
    }
    
    function transferChat() {
        const modal = new bootstrap.Modal(document.getElementById('transferModal'));
        modal.show();
    }
    
    function confirmTransfer() {
        const transferTo = document.getElementById('transferTo').value;
        const reason = document.getElementById('transferReason').value;
        
        if (!transferTo) {
            alert('Selecione um profissional para transferir');
            return;
        }
        
        // Implementation for transfer would go here
        alert('Funcionalidade de transferência será implementada');
    }
    
    // Auto-scroll to bottom on load
    window.addEventListener('load', scrollToBottom);
</script>
@endsection
