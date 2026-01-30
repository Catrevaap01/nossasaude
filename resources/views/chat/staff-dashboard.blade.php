@extends('layouts.app')

@section('title', 'Dashboard de Chat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-comments me-2"></i>Dashboard de Chat</h1>
    <div>
        <span class="badge bg-warning me-2">{{ $waitingRooms->count() }} Aguardando</span>
        <span class="badge bg-success">{{ $myActiveRooms->count() }} Ativos</span>
    </div>
</div>

<div class="row">
    <!-- Waiting Chats -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Chats Aguardando ({{ $waitingRooms->count() }})
                </h5>
            </div>
            <div class="card-body">
                @forelse($waitingRooms as $room)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $room->patient->name }}</h6>
                                <p class="mb-1 text-muted">{{ $room->subject }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $room->created_at->diffForHumans() }}
                                </small>
                                <br>
                                <span class="badge bg-{{ $room->priority === 'urgent' ? 'danger' : ($room->priority === 'high' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($room->priority) }}
                                </span>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-primary" onclick="assignToMe({{ $room->id }})">
                                    <i class="fas fa-user-plus me-1"></i> Atender
                                </button>
                            </div>
                        </div>
                        
                        @if($room->last_message)
                            <div class="mt-2 p-2 bg-light rounded">
                                <small><strong>Última mensagem:</strong> {{ Str::limit($room->last_message->message, 100) }}</small>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Nenhum chat aguardando atendimento</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- My Active Chats -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-comments me-2"></i>
                    Meus Chats Ativos ({{ $myActiveRooms->count() }})
                </h5>
            </div>
            <div class="card-body">
                @forelse($myActiveRooms as $room)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $room->patient->name }}</h6>
                                <p class="mb-1 text-muted">{{ $room->subject }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Ativo há {{ $room->started_at->diffForHumans() }}
                                </small>
                                @if($room->unread_count_for_staff > 0)
                                    <br>
                                    <span class="badge bg-danger">{{ $room->unread_count_for_staff }} não lidas</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('chat.staff', $room) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-comments me-1"></i> Abrir
                                </a>
                            </div>
                        </div>
                        
                        @if($room->last_message)
                            <div class="mt-2 p-2 bg-light rounded">
                                <small>
                                    <strong>{{ $room->last_message->sender_name }}:</strong> 
                                    {{ Str::limit($room->last_message->message, 100) }}
                                </small>
                                <br>
                                <small class="text-muted">{{ $room->last_message->created_at->format('H:i') }}</small>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Nenhum chat ativo no momento</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Estatísticas de Hoje</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        @php
                            $todayChats = \App\Models\ChatRoom::whereDate('created_at', today())->count();
                        @endphp
                        <h3 class="text-primary">{{ $todayChats }}</h3>
                        <p class="mb-0">Chats Iniciados</p>
                    </div>
                    <div class="col-md-3 text-center">
                        @php
                            $completedChats = \App\Models\ChatRoom::whereDate('ended_at', today())->count();
                        @endphp
                        <h3 class="text-success">{{ $completedChats }}</h3>
                        <p class="mb-0">Chats Finalizados</p>
                    </div>
                    <div class="col-md-3 text-center">
                        @php
                            $myChatsToday = \App\Models\ChatRoom::where('medical_staff_id', auth()->id())
                                ->whereDate('started_at', today())->count();
                        @endphp
                        <h3 class="text-info">{{ $myChatsToday }}</h3>
                        <p class="mb-0">Meus Atendimentos</p>
                    </div>
                    <div class="col-md-3 text-center">
                        @php
                            $avgResponseTime = \App\Models\ChatRoom::where('medical_staff_id', auth()->id())
                                ->whereDate('started_at', today())
                                ->whereNotNull('started_at')
                                ->get()
                                ->avg(function($room) {
                                    return $room->started_at->diffInMinutes($room->created_at);
                                });
                        @endphp
                        <h3 class="text-warning">{{ round($avgResponseTime ?? 0) }}min</h3>
                        <p class="mb-0">Tempo Médio Resposta</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-refresh every 10 seconds
    setInterval(function() {
        location.reload();
    }, 10000);
    
    function assignToMe(chatRoomId) {
        fetch(`/chat/${chatRoomId}/assign-to-me`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                alert('Erro ao atribuir chat: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro de conexão');
        });
    }
    
    // Sound notification for new chats
    function playNotificationSound() {
        const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
        audio.play().catch(e => console.log('Could not play notification sound'));
    }
    
    // Check for new waiting chats
    let lastWaitingCount = {{ $waitingRooms->count() }};
    setInterval(function() {
        fetch('/chat/waiting-count')
        .then(response => response.json())
        .then(data => {
            if (data.count > lastWaitingCount) {
                playNotificationSound();
                // Show browser notification if permission granted
                if (Notification.permission === 'granted') {
                    new Notification('Novo chat aguardando', {
                        body: 'Um paciente está aguardando atendimento',
                        icon: '/favicon.ico'
                    });
                }
            }
            lastWaitingCount = data.count;
        })
        .catch(error => console.error('Error checking waiting chats:', error));
    }, 5000);
    
    // Request notification permission
    if (Notification.permission === 'default') {
        Notification.requestPermission();
    }
</script>
@endsection
