@extends('layouts.app')

@section('title', 'Acesso QR - ' . $patient->name)

@section('content')
<div class="container-fluid">
    <!-- Header with QR Access Info -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-qrcode fa-2x me-3"></i>
                <div>
                    <h5 class="mb-1">Acesso via QR Code</h5>
                    <p class="mb-0">Você acessou o histórico do paciente através do código QR. Todas as informações médicas estão disponíveis abaixo.</p>
                </div>
                <div class="ms-auto">
                    <span class="badge bg-primary">Código: {{ $code }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Patient Info Sidebar -->
        <div class="col-lg-4 mb-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-injured me-2"></i>
                        Informações do Paciente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 2rem;">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><strong>Nome:</strong></td>
                            <td>{{ $patient->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Documento:</strong></td>
                            <td>{{ $patient->document_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Idade:</strong></td>
                            <td>{{ $patient->age }} anos</td>
                        </tr>
                        <tr>
                            <td><strong>Género:</strong></td>
                            <td>{{ $patient->gender == 'male' ? 'Masculino' : ($patient->gender == 'female' ? 'Feminino' : 'Outro') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Telefone:</strong></td>
                            <td>{{ $patient->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $patient->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Admissão:</strong></td>
                            <td>{{ $patient->admission_date->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @switch($patient->status)
                                    @case('active')
                                        <span class="badge bg-success">Ativo</span>
                                        @break
                                    @case('discharged')
                                        <span class="badge bg-secondary">Alta</span>
                                        @break
                                    @case('transferred')
                                        <span class="badge bg-warning">Transferido</span>
                                        @break
                                @endswitch
                            </td>
                        </tr>
                    </table>

                    @if($patient->allergies)
                    <div class="mt-3">
                        <strong>Alergias:</strong><br>
                        @foreach($patient->allergies as $allergy)
                            <span class="badge bg-danger me-1 mb-1">{{ $allergy }}</span>
                        @endforeach
                    </div>
                    @endif

                    @if($patient->emergency_contact)
                    <div class="mt-3">
                        <strong>Contacto de Emergência:</strong><br>
                        <span class="text-muted">{{ $patient->emergency_contact }}</span>
                    </div>
                    @endif

                    @if($patient->medical_history)
                    <div class="mt-3">
                        <strong>Histórico Médico:</strong><br>
                        <small class="text-muted">{{ Str::limit($patient->medical_history, 200) }}</small>
                    </div>
                    @endif
                </div>
                
                <!-- Quick Actions -->
                <div class="card-footer">
                    <h6 class="mb-3">Ações Rápidas</h6>
                    <div class="d-grid gap-2">
                        <button class="btn btn-success btn-sm" onclick="quickAction('add_to_shift')">
                            <i class="fas fa-plus me-1"></i> Adicionar ao Meu Turno
                        </button>
                        <button class="btn btn-info btn-sm" onclick="quickAction('start_chat')">
                            <i class="fas fa-comments me-1"></i> Iniciar Chat
                        </button>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#vitalSignsModal">
                            <i class="fas fa-heartbeat me-1"></i> Registar Sinais Vitais
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="quickAction('emergency_alert')">
                            <i class="fas fa-exclamation-triangle me-1"></i> Alerta de Emergência
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Navigation Tabs -->
            <ul class="nav nav-tabs mb-4" id="patientTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button" role="tab">
                        <i class="fas fa-file-medical me-1"></i> Registos Médicos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="vitals-tab" data-bs-toggle="tab" data-bs-target="#vitals" type="button" role="tab">
                        <i class="fas fa-heartbeat me-1"></i> Sinais Vitais
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="medications-tab" data-bs-toggle="tab" data-bs-target="#medications" type="button" role="tab">
                        <i class="fas fa-pills me-1"></i> Medicações
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="shifts-tab" data-bs-toggle="tab" data-bs-target="#shifts" type="button" role="tab">
                        <i class="fas fa-clock me-1"></i> Turnos
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="patientTabsContent">
                <!-- Medical Records Tab -->
                <div class="tab-pane fade show active" id="records" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Registos Médicos Completos</h5>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newRecordModal">
                                <i class="fas fa-plus me-1"></i> Novo Registo
                            </button>
                        </div>
                        <div class="card-body">
                            @forelse($patient->medicalRecords->sortByDesc('recorded_at') as $record)
                                <div class="border-start border-3 border-primary ps-3 mb-4">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                {{ $record->title }}
                                                <span class="badge bg-secondary ms-2">{{ ucfirst($record->type) }}</span>
                                            </h6>
                                            <p class="mb-2">{{ $record->description }}</p>
                                            
                                            @if($record->vital_signs)
                                            <div class="row mb-2">
                                                @foreach($record->vital_signs as $key => $value)
                                                <div class="col-md-3 col-sm-6">
                                                    <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</small><br>
                                                    <strong>{{ $value }}</strong>
                                                </div>
                                                @endforeach
                                            </div>
                                            @endif

                                            @if($record->medications)
                                            <div class="mb-2">
                                                <small class="text-muted">Medicações:</small><br>
                                                @foreach($record->medications as $med)
                                                    <span class="badge bg-info me-1">{{ $med }}</span>
                                                @endforeach
                                            </div>
                                            @endif

                                            @if($record->procedures)
                                            <div class="mb-2">
                                                <small class="text-muted">Procedimentos:</small><br>
                                                @foreach($record->procedures as $proc)
                                                    <span class="badge bg-warning me-1">{{ $proc }}</span>
                                                @endforeach
                                            </div>
                                            @endif

                                            @if($record->observations)
                                            <div class="mb-2">
                                                <small class="text-muted">Observações:</small><br>
                                                <em>{{ $record->observations }}</em>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="text-end ms-3">
                                            <small class="text-muted">
                                                {{ $record->recorded_at->format('d/m/Y H:i') }}<br>
                                                por {{ $record->creator->name }}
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

                <!-- Vital Signs Tab -->
                <div class="tab-pane fade" id="vitals" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Histórico de Sinais Vitais</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $vitalRecords = $patient->medicalRecords->where('type', 'vital_signs')->sortByDesc('recorded_at');
                            @endphp
                            
                            @forelse($vitalRecords as $record)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">{{ $record->recorded_at->format('d/m/Y H:i') }}</h6>
                                            <small class="text-muted">por {{ $record->creator->name }}</small>
                                        </div>
                                        
                                        @if($record->vital_signs)
                                        <div class="row">
                                            @foreach($record->vital_signs as $key => $value)
                                            <div class="col-md-3 col-sm-6 mb-2">
                                                <div class="text-center p-2 bg-light rounded">
                                                    <small class="text-muted d-block">{{ ucfirst(str_replace('_', ' ', $key)) }}</small>
                                                    <strong class="h5">{{ $value }}</strong>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                        
                                        @if($record->description)
                                        <div class="mt-3">
                                            <small class="text-muted">Observações:</small>
                                            <p class="mb-0">{{ $record->description }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-heartbeat fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Nenhum registo de sinais vitais encontrado.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Medications Tab -->
                <div class="tab-pane fade" id="medications" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Histórico de Medicações</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $medicationRecords = $patient->medicalRecords->where('type', 'medication')->sortByDesc('recorded_at');
                            @endphp
                            
                            @forelse($medicationRecords as $record)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">{{ $record->title }}</h6>
                                                <p class="mb-2">{{ $record->description }}</p>
                                                
                                                @if($record->medications)
                                                <div class="mb-2">
                                                    @foreach($record->medications as $med)
                                                        <span class="badge bg-info me-1 mb-1">{{ $med }}</span>
                                                    @endforeach
                                                </div>
                                                @endif
                                                
                                                @if($record->observations)
                                                <small class="text-muted">{{ $record->observations }}</small>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted">
                                                    {{ $record->recorded_at->format('d/m/Y H:i') }}<br>
                                                    {{ $record->creator->name }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Nenhum registo de medicação encontrado.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Shifts Tab -->
                <div class="tab-pane fade" id="shifts" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Histórico de Turnos</h5>
                        </div>
                        <div class="card-body">
                            @forelse($patient->shifts as $shift)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    {{ $shift->user->name }}
                                                    <span class="badge bg-{{ $shift->user->role === 'doctor' ? 'primary' : 'success' }}">
                                                        {{ ucfirst($shift->user->role) }}
                                                    </span>
                                                </h6>
                                                <p class="mb-1">Departamento: {{ $shift->department }}</p>
                                                <small class="text-muted">
                                                    {{ $shift->start_time->format('d/m/Y H:i') }} - 
                                                    {{ $shift->end_time ? $shift->end_time->format('H:i') : 'Em andamento' }}
                                                </small>
                                                @if($shift->notes)
                                                <p class="mt-2 mb-0"><em>{{ $shift->notes }}</em></p>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="badge bg-{{ $shift->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($shift->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Nenhum turno associado encontrado.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
@include('medical.patients.modals.new-record')
@include('medical.patients.modals.vital-signs')
@endsection

@section('scripts')
<script>
    function quickAction(action) {
        fetch(`{{ route('patients.quick-actions', $patient) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ action: action })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message);
                    if (action === 'add_to_shift') {
                        location.reload();
                    }
                }
            } else {
                alert(data.message || 'Erro ao executar ação');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erro de conexão');
        });
    }

    // Auto-refresh patient data every 2 minutes
    setInterval(function() {
        // Only refresh if user is still on the page
        if (document.visibilityState === 'visible') {
            location.reload();
        }
    }, 120000);
</script>
@endsection
