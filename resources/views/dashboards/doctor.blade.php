<div class="row">
    <div class="col-12">
        <h1 class="mb-4">
            <i class="fas fa-user-md text-primary me-2"></i>
            Painel Médico -  {{ auth()->user()->name }}
        </h1>
    </div>
</div>

<!-- Doctor Statistics -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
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
                        <p class="mb-0">Pacientes no Turno</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-injured fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        @php
                            $activeShift = \App\Models\Shift::where('user_id', auth()->id())
                                ->where('status', 'active')
                                ->first();
                        @endphp
                        <h4>{{ $activeShift ? $activeShift->duration : 0 }}h</h4>
                        <p class="mb-0">Horas no Turno Atual</p>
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
                            $todayRecords = \App\Models\MedicalRecord::where('created_by', auth()->id())
                                ->whereDate('created_at', today())
                                ->count();
                        @endphp
                        <h4>{{ $todayRecords }}</h4>
                        <p class="mb-0">Registos Hoje</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-medical fa-2x"></i>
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
                            $criticalNotifications = \App\Models\Notification::where('user_id', auth()->id())
                                ->where('priority', 'critical')
                                ->where('is_read', false)
                                ->count();
                        @endphp
                        <h4>{{ $criticalNotifications }}</h4>
                        <p class="mb-0">Alertas Críticos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Doctor Actions -->
<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ações Médicas</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('patients.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-users me-2"></i> Ver Pacientes
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('patients.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i> Novo Paciente
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        @if(!$activeShift)
                        <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#startShiftModal">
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
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#qrScanModal">
                            <i class="fas fa-qrcode me-2"></i> Ler QR Code
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('shifts.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-history me-2"></i> Histórico Turnos
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="button" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#emergencyModal">
                            <i class="fas fa-ambulance me-2"></i> Emergência
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Shift Info -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Turno Atual</h5>
            </div>
            <div class="card-body">
                @if($activeShift)
                    <div class="text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-clock fa-2x"></i>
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

<!-- My Patients (if in active shift) -->
@if($activeShift && $activeShift->patients->count() > 0)
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meus Pacientes no Turno</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($activeShift->patients as $patient)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title">{{ $patient->name }}</h6>
                                <p class="card-text">
                                    <small class="text-muted">{{ $patient->document_number }}</small><br>
                                    <span class="badge bg-{{ $patient->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($patient->status) }}
                                    </span>
                                </p>
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-primary">
                                    Ver Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Medical Records -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meus Registos Médicos Recentes</h5>
            </div>
            <div class="card-body">
                @php
                    $myRecords = \App\Models\MedicalRecord::with(['patient', 'creator'])
                        ->where('created_by', auth()->id())
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                
                @forelse($myRecords as $record)
                    <div class="border-start border-3 border-primary ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">
                                    {{ $record->title }}
                                    <span class="badge bg-secondary ms-2">{{ ucfirst($record->type) }}</span>
                                </h6>
                                <p class="mb-1">
                                    <strong>Paciente:</strong> {{ $record->patient->name }}
                                </p>
                                <p class="mb-0 text-muted">{{ Str::limit($record->description, 100) }}</p>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">
                                    {{ $record->recorded_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-file-medical fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Nenhum registo médico encontrado.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('partials.modals')
