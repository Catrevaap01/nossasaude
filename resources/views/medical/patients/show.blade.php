@extends('layouts.app')

@section('title', $patient->name)

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Patient Info Card -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informações do Paciente</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('patients.edit', $patient) }}">
                            <i class="fas fa-edit me-2"></i> Editar
                        </a></li>
                        @if($patient->qrCode)
                        <li><a class="dropdown-item" href="{{ route('patients.wristband', $patient) }}" target="_blank">
                            <i class="fas fa-print me-2"></i> Imprimir Pulseira
                        </a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <table class="table table-sm">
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
                        <span class="badge bg-danger me-1">{{ $allergy }}</span>
                    @endforeach
                </div>
                @endif

                @if($patient->qrCode)
                <div class="mt-3 text-center">
                    <div class="border p-2 d-inline-block">
                        <img src="{{ asset($patient->qrCode->file_path) }}" alt="QR Code" style="width: 100px;">
                    </div>
                    <br>
                    <small class="text-muted">{{ $patient->qrCode->code }}</small>
                </div>
                @endif
            </div>
        </div>

        <!-- Emergency Contact -->
        @if($patient->emergency_contact)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Contacto de Emergência</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $patient->emergency_contact }}</p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#newRecordModal">
                            <i class="fas fa-plus me-2"></i> Novo Registo
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#vitalSignsModal">
                            <i class="fas fa-heartbeat me-2"></i> Sinais Vitais
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#medicationModal">
                            <i class="fas fa-pills me-2"></i> Medicação
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#observationModal">
                            <i class="fas fa-notes-medical me-2"></i> Observação
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical Records -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Registos Médicos</h5>
            </div>
            <div class="card-body">
                @forelse($patient->medicalRecords->sortByDesc('recorded_at') as $record)
                <div class="border-start border-3 border-primary ps-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">
                                {{ $record->title }}
                                <span class="badge bg-secondary ms-2">{{ ucfirst($record->type) }}</span>
                            </h6>
                            <p class="mb-1">{{ $record->description }}</p>
                            
                            @if($record->vital_signs)
                            <div class="row mt-2">
                                @foreach($record->vital_signs as $key => $value)
                                <div class="col-md-3">
                                    <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</small><br>
                                    <strong>{{ $value }}</strong>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            @if($record->medications)
                            <div class="mt-2">
                                <small class="text-muted">Medicações:</small>
                                @foreach($record->medications as $med)
                                    <span class="badge bg-info me-1">{{ $med }}</span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        <div class="text-end">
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
</div>

<!-- New Record Modal -->
<div class="modal fade" id="newRecordModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('patients.records.store', $patient) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Novo Registo Médico</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo de Registo</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Selecionar...</option>
                            <option value="vital_signs">Sinais Vitais</option>
                            <option value="medication">Medicação</option>
                            <option value="procedure">Procedimento</option>
                            <option value="observation">Observação</option>
                            <option value="diagnosis">Diagnóstico</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Título</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Registo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Vital Signs Modal -->
<div class="modal fade" id="vitalSignsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('patients.records.store', $patient) }}">
                @csrf
                <input type="hidden" name="type" value="vital_signs">
                <input type="hidden" name="title" value="Sinais Vitais">
                <div class="modal-header">
                    <h5 class="modal-title">Registar Sinais Vitais</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="temperature" class="form-label">Temperatura (°C)</label>
                            <input type="number" step="0.1" class="form-control" name="vital_signs[temperature]" min="30" max="45">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="heart_rate" class="form-label">Freq. Cardíaca (bpm)</label>
                            <input type="number" class="form-control" name="vital_signs[heart_rate]" min="30" max="200">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="systolic" class="form-label">Pressão Sistólica</label>
                            <input type="number" class="form-control" name="vital_signs[systolic]" min="60" max="250">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="diastolic" class="form-label">Pressão Diastólica</label>
                            <input type="number" class="form-control" name="vital_signs[diastolic]" min="40" max="150">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="oxygen_saturation" class="form-label">Saturação O2 (%)</label>
                        <input type="number" class="form-control" name="vital_signs[oxygen_saturation]" min="70" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Observações</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Observações sobre os sinais vitais..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Registar Sinais</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
