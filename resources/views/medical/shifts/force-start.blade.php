@extends('layouts.app')

@section('title', 'Iniciar Turno Obrigatório')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Turno Obrigatório
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Atenção:</strong> Como profissional de saúde, deve iniciar um turno para aceder ao sistema. 
                        Isto garante o controlo adequado das suas atividades e responsabilidades.
                    </div>

                    <form method="POST" action="{{ route('shifts.store') }}" id="shiftForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label">Departamento *</label>
                                <select class="form-select @error('department') is-invalid @enderror" 
                                        id="department" name="department" required>
                                    <option value="">Selecionar departamento...</option>
                                    <option value="emergencia" {{ old('department') == 'emergencia' ? 'selected' : '' }}>Emergência</option>
                                    <option value="cardiologia" {{ old('department') == 'cardiologia' ? 'selected' : '' }}>Cardiologia</option>
                                    <option value="neurologia" {{ old('department') == 'neurologia' ? 'selected' : '' }}>Neurologia</option>
                                    <option value="pediatria" {{ old('department') == 'pediatria' ? 'selected' : '' }}>Pediatria</option>
                                    <option value="ortopedia" {{ old('department') == 'ortopedia' ? 'selected' : '' }}>Ortopedia</option>
                                    <option value="ginecologia" {{ old('department') == 'ginecologia' ? 'selected' : '' }}>Ginecologia</option>
                                    <option value="cirurgia" {{ old('department') == 'cirurgia' ? 'selected' : '' }}>Cirurgia</option>
                                    <option value="medicina_interna" {{ old('department') == 'medicina_interna' ? 'selected' : '' }}>Medicina Interna</option>
                                    <option value="uti" {{ old('department') == 'uti' ? 'selected' : '' }}>UTI</option>
                                    <option value="outro" {{ old('department') == 'outro' ? 'selected' : '' }}>Outro</option>
                                </select>
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="shift_type" class="form-label">Tipo de Turno</label>
                                <select class="form-select" id="shift_type" name="shift_type">
                                    <option value="normal">Normal (8 horas)</option>
                                    <option value="extended">Estendido (12 horas)</option>
                                    <option value="emergency">Emergência</option>
                                    <option value="on_call">Sobreaviso</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Observações do Turno</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Observações sobre o turno, objetivos, pacientes específicos, etc.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="patient_ids" class="form-label">Pacientes Atribuídos (opcional)</label>
                            <select class="form-select" id="patient_ids" name="patient_ids[]" multiple size="5">
                                @foreach(\App\Models\Patient::where('status', 'active')->orderBy('name')->get() as $patient)
                                    <option value="{{ $patient->id }}">
                                        {{ $patient->name }} ({{ $patient->document_number }}) - {{ $patient->age }} anos
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">
                                Mantenha Ctrl pressionado para selecionar múltiplos pacientes
                            </small>
                        </div>

                        <div class="alert alert-warning" role="alert">
                            <h6><i class="fas fa-clock me-2"></i>Informações Importantes:</h6>
                            <ul class="mb-0">
                                <li>O turno será iniciado automaticamente no momento atual</li>
                                <li>Duração máxima: 12 horas (finalização automática)</li>
                                <li>Deve finalizar o turno manualmente antes de sair</li>
                                <li>O sistema terminará a sessão automaticamente após 12 horas</li>
                                <li>Apenas uma sessão ativa por utilizador é permitida</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg" id="startShiftBtn">
                                <i class="fas fa-play me-2"></i>
                                Iniciar Turno Agora
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer text-center">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        Sistema de controlo de turnos para garantir a segurança e qualidade do atendimento
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Time Display -->
<div class="position-fixed bottom-0 end-0 m-3">
    <div class="card bg-dark text-white">
        <div class="card-body p-2 text-center">
            <small>Hora Atual</small><br>
            <strong id="currentTime">{{ now()->format('H:i:s') }}</strong>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Update current time every second
    setInterval(function() {
        const now = new Date();
        document.getElementById('currentTime').textContent = 
            now.toLocaleTimeString('pt-PT', { hour12: false });
    }, 1000);

    // Form submission with loading state
    document.getElementById('shiftForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('startShiftBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando Turno...';
    });

    // Auto-select user's default department if available
    @if(auth()->user()->department)
        document.getElementById('department').value = '{{ strtolower(str_replace(' ', '_', auth()->user()->department)) }}';
    @endif

    // Logout confirmation function
    function confirmLogout() {
        if (confirm('Tem certeza que deseja sair do sistema? Todos os dados não salvos serão perdidos.')) {
            document.getElementById('logout-form').submit();
        }
    }

    // Prevent back button
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };

    // Warn before leaving page
    window.addEventListener('beforeunload', function (e) {
        e.preventDefault();
        e.returnValue = '';
    });
</script>
@endsection