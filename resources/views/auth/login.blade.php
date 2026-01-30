<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistema de Gestão Hospitalar</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease-in-out;
        }

        .login-card h3 {
            font-weight: 700;
            color: #333;
        }

        .session-warning {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
            color: #000;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(101, 153, 255, 0.25);
        }

        .btn-primary {
            background-color: #4c68d7;
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #3b55c4;
        }

        .text-muted {
            font-size: 0.9rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="fas fa-hospital-alt fa-3x text-primary mb-3"></i>
            <h3>Sistema de Gestão Clínica</h3>
            <p class="text-muted">Faça login para continuar</p>
        </div>

        <!-- Session Security Notice -->
        <div class="session-warning">
            <strong><i class="fas fa-shield-alt me-2"></i>Segurança da Sessão</strong><br>
            • Apenas uma sessão ativa por utilizador<br>
            • Médicos/Enfermeiros devem iniciar turno<br>
            • Sessão termina automaticamente após 12h de turno
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}" required>
                </div>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                        <i class="fas fa-eye" id="passwordToggle"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Lembrar-me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                <i class="fas fa-sign-in-alt me-2"></i> Entrar
            </button>
        </form>

        <div class="mt-4 text-center">
            <small class="text-muted">
                <i class="fas fa-clock me-1"></i>
                <span id="currentTime">{{ now()->format('d/m/Y H:i:s') }}</span>
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordToggle.className = 'fas fa-eye';
            }
        }

        // Atualizar horário
        setInterval(() => {
            const now = new Date();
            document.getElementById('currentTime').textContent =
                now.toLocaleDateString('pt-PT') + ' ' + now.toLocaleTimeString('pt-PT');
        }, 1000);

        // Estado de carregamento ao enviar o formulário
        document.querySelector('form').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Entrando...';
        });

        // Alerta de sessão anterior
        @if(session('session_takeover'))
            setTimeout(() => {
                alert('A sua sessão anterior foi terminada porque fez login noutro dispositivo.');
            }, 1000);
        @endif
    </script>
</body>
</html>
