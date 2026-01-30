<div class="row">
    <div class="col-12">
        <h1 class="mb-4">
            <i class="fas fa-user-nurse text-success me-2"></i>
            Painel Enfermagem - {{ auth()->user()->name }}
        </h1>
    </div>
</div>

<!-- Nurse Statistics -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $myPatients = \App\Models\Shift::where('user_id', auth()->id())
                                ->where('status', 'active')
                                ->with('patients')
                                ->first();
                            $patientCount = $myPatients ? $myPatients->patients->count() : 0;
                        @endphp
                        <h4>{{ $patientCount }}</h4>
                        <p class="mb-0">Pacientes Atribuídos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-injured fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $activeShift = \App\Models\Shift::where('user_id', auth()->id())
                                ->where('status', 'active')
                                ->first();
                        @endphp
                        <h4>{{ $activeShift ? $activeShift->duration : 0 }}h</h4>
                        <p class="mb-0">Horas no Turno</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $todayVitals = \App\Models\MedicalRecord::where('created_by', auth()->id())
                                ->where('type', 'vital_signs')
                                ->whereDate('created_at', today())
                                ->count();
                        @endphp
                        <h4>{{ $todayVitals }}</h4>
                        <p class="mb-0">Sinais Vitais Hoje</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-heartbeat fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $medicationReminders = \App\Models\Notification::where('user_id', auth()->id())
                                ->where('type', 'medication')
                                ->where('is_read', false)
                                ->count();
                        @endphp
                        <h4>{{ $medicationReminders }}</h4>
                        <p class="mb-0">Medicações Pendentes</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-pills fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Nurse Actions -->
<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ações de Enfermagem</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#vitalSignsQuickModal">
                            <i class="fas fa-heartbeat me-2"></i> Sinais Vitais
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#medicationModal">
                            <i class="fas fa-pills me-2"></i> Medicação
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('patients.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-users me-2"></i> Ver Pacientes
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        @if(!$activeShift)
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#startShiftModal">
                            <i class="fas fa-play me-2"></i> Iniciar Turno
                        </button>
                        @else
                        <form method="POST" action="{{ route('shifts.end', $activeShift) }}" class="d-inline w-100">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Finalizar turno?')">
                                <i class="fas fa-stop me-2"></i> Finalizar Turno
                            </button>
                        </form>
                        @endif
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="button" class="btn btn-secondary w-100" data-bs-toggle="modal" data-bs-target="#qrScanModal">
                            <i class="fas fa-qrcode me-2"></i> Ler QR Code
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="button" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#observationModal">
                            <i class="fas fa-notes-medical me-2"></i> Observação
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shift Status -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Status do Turno</h5>
            </div>
            <div class="card-body">
                @if($activeShift)
                    <div class="text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-user-nurse fa-2x"></i>
                        </div>
                        <h6>{{ $activeShift->department }}</h6>
                        <p class="mb-1">Início: {{ $activeShift->start_time->format('H:i') }}</p>
                        <p class="mb-1">Duração: {{ $activeShift->duration }}h</p>
                        <p class="mb-0">Pacientes: {{ $activeShift->patients->count() }}</p>
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-clock fa-3x mb-3"></i>
                        <p>Nenhum turno ativo</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Medication Reminders -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lembretes de Medicação</h5>
            </div>
            <div class="card-body">
                @php
                    $medicationNotifications = \App\Models\Notification::where('user_id', auth()->id())
                        ->where('type', 'medication')
                        ->where('is_read', false)
                        ->with('patient')
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                
                @forelse($medicationNotifications as $notification)
                    <div class="alert alert-warning d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $notification->patient->name ?? 'Paciente' }}</strong><br>
                            <small>{{ $notification->message }}</small>
                        </div>
                        <button class="btn btn-sm btn-success" onclick="markAsRead({{ $notification->id }})">
                            <i class="fas fa-check"></i>
                        </button>
                    </div>
                @empty
                    <div class="text-center py-3">
                        <i class="fas fa-pills fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Nenhum lembrete pendente</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- My Patients -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meus Pacientes</h5>
            </div>
            <div class="card-body">
                @if($activeShift && $activeShift->patients->count() > 0)
                    @foreach($activeShift->patients->take(5) as $patient)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong>{{ $patient->name }}</strong><br>
                                <small class="text-muted">{{ $patient->document_number }}</small>
                            </div>
                            <div>
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary">
                                    Ver
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-user-injured fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Nenhum paciente atribuído</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Vital Signs -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Sinais Vitais Registados Hoje</h5>
            </div>
            <div class="card-body">
                @php
                    $todayVitalSigns = \App\Models\MedicalRecord::with(['patient'])
                        ->where('created_by', auth()->id())
                        ->where('type', 'vital_signs')
                        ->whereDate('created_at', today())
                        ->latest()
                        ->get();
                @endphp
                
                @forelse($todayVitalSigns as $record)
                    <div class="border-start border-3 border-success ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $record->patient->name }}</h6>
                                @if($record->vital_signs)
                                <div class="row">
                                    @foreach($record->vital_signs as $key => $value)
                                    <div class="col-md-3">
                                        <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</small><br>
                                        <strong>{{ $value }}</strong>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            <div class="text-end">
                                <small class="text-muted">
                                    {{ $record->recorded_at->format('H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-heartbeat fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Nenhum sinal vital registado hoje.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('partials.modals')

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
</script>
