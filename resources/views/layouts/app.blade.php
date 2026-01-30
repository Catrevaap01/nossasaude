<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Sistema de Gestão Clínica')</title>
    
    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #2c3e50;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 0.75rem 1rem;
        }
        .sidebar .nav-link:hover {
            background-color: #34495e;
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }
        .main-content {
            margin-left: 0;
        }
        @media (min-width: 768px) {
            .main-content {
                margin-left: 250px;
            }
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.75rem;
        }
        .chat-notification {
            background: #28a745;
            color: white;
        }
        .shift-timer {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .shift-warning {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            color: #000;
        }
        .shift-danger {
            background: linear-gradient(45deg, #dc3545, #e74c3c);
            color: white;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar position-fixed d-none d-md-block" style="width: 250px;">
            <div class="p-3">
                <h5 class="text-white">Sistema Hospitalar</h5>
                <hr class="text-white">
                
                <!-- Shift Status Display -->
                @if(auth()->user() && (auth()->user()->isDoctor() || auth()->user()->isNurse()))
                    @php
                        $activeShift = \App\Models\Shift::where('user_id', auth()->id())
                            ->where('status', 'active')
                            ->first();
                    @endphp
                    
                    @if($activeShift)
                        @php
                            $hoursWorked = $activeShift->start_time->diffInHours(now());
                            $minutesWorked = $activeShift->start_time->diffInMinutes(now()) % 60;
                            $shiftClass = $hoursWorked >= 10 ? 'shift-danger' : ($hoursWorked >= 8 ? 'shift-warning' : '');
                        @endphp
                        <div class="shift-timer {{ $shiftClass }} mb-3 text-center" id="shiftTimer">
                            <i class="fas fa-clock me-1"></i>
                            <span id="shiftDuration">{{ sprintf('%02d:%02d', $hoursWorked, $minutesWorked) }}</span>
                            <br><small>{{ $activeShift->department }}</small>
                        </div>
                    @else
                        <div class="alert alert-warning text-center p-2 mb-3">
                            <small><i class="fas fa-exclamation-triangle"></i> Sem turno ativo</small>
                        </div>
                    @endif
                @endif
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Home
                        </a>
                    </li>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isDoctor() || auth()->user()->isNurse())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}">
                            <i class="fas fa-user-injured me-2"></i> Pacientes
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shifts.*') ? 'active' : '' }}" href="{{ route('shifts.index') }}">
                            <i class="fas fa-clock me-2"></i> Turnos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.staff-dashboard') }}">
                            <i class="fas fa-comments me-2"></i> Chat
                            @php
                                $waitingChats = \App\Models\ChatRoom::where('status', 'waiting')->count();
                                $myActiveChats = \App\Models\ChatRoom::where('medical_staff_id', auth()->id())
                                    ->where('status', 'active')
                                    ->withCount(['messages as unread_count' => function($query) {
                                        $query->where('sender_type', 'patient')->where('is_read', false);
                                    }])
                                    ->get()
                                    ->sum('unread_count');
                            @endphp
                            @if($waitingChats > 0)
                                <span class="notification-badge">{{ $waitingChats }}</span>
                            @elseif($myActiveChats > 0)
                                <span class="notification-badge chat-notification">{{ $myActiveChats }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="fas fa-users-cog me-2"></i> Administração
                        </a>
                    </li>
                    @endif
                </ul>

                <!-- Quick Shift Actions -->
                @if(auth()->user() && (auth()->user()->isDoctor() || auth()->user()->isNurse()))
                    <hr class="text-white">
                    <div class="text-center">
                        @if($activeShift ?? false)
                            <form method="POST" action="{{ route('shifts.end', $activeShift) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm w-100" 
                                        onclick="return confirm('Finalizar turno e terminar sessão?')">
                                    <i class="fas fa-stop me-1"></i> Finalizar Turno
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <!-- Shift Timer for Mobile -->
                    @if(auth()->user() && (auth()->user()->isDoctor() || auth()->user()->isNurse()) && ($activeShift ?? false))
                        <div class="d-md-none">
                            <span class="badge bg-success">
                                <i class="fas fa-clock me-1"></i>
                                <span id="mobileShiftTimer">{{ sprintf('%02d:%02d', $hoursWorked ?? 0, $minutesWorked ?? 0) }}</span>
                            </span>
                        </div>
                    @endif
                    
                    <div class="ms-auto d-flex align-items-center">
                        <!-- Session Info -->
                        <div class="me-3 d-none d-md-block">
                            <small class="text-muted">
                                <i class="fas fa-desktop me-1"></i>
                                IP: {{ request()->ip() }}
                            </small>
                        </div>

                        <!-- Chat Notifications -->
                        @if(auth()->user()->isDoctor() || auth()->user()->isNurse())
                        <div class="dropdown me-3">
                            <button class="btn btn-outline-success position-relative" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-comments"></i>
                                @if($waitingChats > 0 || $myActiveChats > 0)
                                    <span class="notification-badge {{ $waitingChats > 0 ? '' : 'chat-notification' }}">
                                        {{ $waitingChats > 0 ? $waitingChats : $myActiveChats }}
                                    </span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                                <li><h6 class="dropdown-header">Chat</h6></li>
                                @if($waitingChats > 0)
                                    <li><a class="dropdown-item" href="{{ route('chat.staff-dashboard') }}">
                                        <i class="fas fa-clock text-warning me-2"></i>
                                        {{ $waitingChats }} paciente(s) aguardando
                                    </a></li>
                                @endif
                                @if($myActiveChats > 0)
                                    <li><a class="dropdown-item" href="{{ route('chat.staff-dashboard') }}">
                                        <i class="fas fa-comment text-success me-2"></i>
                                        {{ $myActiveChats }} mensagem(ns) não lida(s)
                                    </a></li>
                                @endif
                                @if($waitingChats == 0 && $myActiveChats == 0)
                                    <li><span class="dropdown-item-text text-muted">Nenhuma notificação</span></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="{{ route('chat.staff-dashboard') }}">Ver todos os chats</a></li>
                            </ul>
                        </div>
                        @endif

                        <!-- Regular Notifications -->
                        <div class="dropdown me-3">
                            <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                @php
                                    $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())
                                        ->where('is_read', false)
                                        ->count();
                                @endphp
                                @if($unreadNotifications > 0)
                                    <span class="notification-badge">{{ $unreadNotifications }}</span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                                <li><h6 class="dropdown-header">Notificações</h6></li>
                                @php
                                    $notifications = \App\Models\Notification::where('user_id', auth()->id())
                                        ->where('is_read', false)
                                        ->latest()
                                        ->limit(5)
                                        ->get();
                                @endphp
                                @forelse($notifications as $notification)
                                    <li><a class="dropdown-item" href="#" onclick="markAsRead({{ $notification->id }})">
                                        <i class="fas fa-{{ $notification->type === 'critical' ? 'exclamation-triangle text-danger' : 'info-circle text-info' }} me-2"></i>
                                        {{ Str::limit($notification->message, 50) }}
                                    </a></li>
                                @empty
                                    <li><span class="dropdown-item-text text-muted">Nenhuma notificação</span></li>
                                @endforelse
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="#">Ver todas</a></li>
                            </ul>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Sair
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Shift timer update
        @if(auth()->user() && (auth()->user()->isDoctor() || auth()->user()->isNurse()))
        function updateShiftTimer() {
            fetch('/shifts/check-status')
            .then(response => response.json())
            .then(data => {
                if (data.force_logout) {
                    alert(data.message);
                    window.location.href = '/login';
                    return;
                }
                
                if (!data.has_active_shift) {
                    window.location.href = data.redirect;
                    return;
                }
                
                // Update timer display
                const timer = document.getElementById('shiftTimer');
                const mobileTimer = document.getElementById('mobileShiftTimer');
                
                if (timer && data.shift_duration !== undefined) {
                    const hours = Math.floor(data.shift_duration);
                    const minutes = Math.floor((data.shift_duration - hours) * 60);
                    const timeStr = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
                    
                    const durationSpan = document.getElementById('shiftDuration');
                    if (durationSpan) durationSpan.textContent = timeStr;
                    if (mobileTimer) mobileTimer.textContent = timeStr;
                    
                    // Update timer color based on duration
                    if (hours >= 10) {
                        timer.className = 'shift-timer shift-danger mb-3 text-center';
                    } else if (hours >= 8) {
                        timer.className = 'shift-timer shift-warning mb-3 text-center';
                    } else {
                        timer.className = 'shift-timer mb-3 text-center';
                    }
                }
            })
            .catch(error => console.error('Error checking shift status:', error));
        }

        // Update shift timer every minute
        setInterval(updateShiftTimer, 60000);
        @endif

        // Auto-refresh chat notifications every 30 seconds
        setInterval(function() {
            const chatBadges = document.querySelectorAll('.notification-badge');
            // Only refresh if we're not on a chat page to avoid interrupting conversations
            if (!window.location.pathname.includes('/chat/')) {
                fetch('/chat/waiting-count')
                .then(response => response.json())
                .then(data => {
                    // Update badges if needed
                    // This is a simplified version - in production you'd want more sophisticated updates
                })
                .catch(error => console.error('Error:', error));
            }
        }, 30000);

        // Warn before closing tab/browser if on shift
        @if(auth()->user() && (auth()->user()->isDoctor() || auth()->user()->isNurse()))
        window.addEventListener('beforeunload', function (e) {
            // Only show warning if user has active shift
            @if(($activeShift ?? false))
                e.preventDefault();
                e.returnValue = 'Tem um turno ativo. Tem certeza que deseja sair?';
            @endif
        });
        @endif
    </script>
    
    @yield('scripts')
</body>
</html>
