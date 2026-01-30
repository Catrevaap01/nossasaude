@extends('layouts.app')

@section('title', 'Gestão de Turnos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestão de Turnos</h1>
    @if(!$activeShift)
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#startShiftModal">
        <i class="fas fa-play me-2"></i> Iniciar Turno
    </button>
    @else
    <form method="POST" action="{{ route('shifts.end', $activeShift) }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja finalizar o turno?')">
            <i class="fas fa-stop me-2"></i> Finalizar Turno
        </button>
    </form>
    @endif
</div>

@if($activeShift)
<div class="alert alert-success" role="alert">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-clock me-2"></i>
            <strong>Turno Ativo:</strong> {{ $activeShift->department }} 
            - Iniciado às {{ $activeShift->start_time->format('H:i') }}
            ({{ $activeShift->start_time->diffForHumans() }})
        </div>
        <div>
            <span class="badge bg-success">{{ $activeShift->duration }}h trabalhadas</span>
        </div>
    </div>
</div>
@endif

<!-- Shifts History -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Histórico de Turnos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Departamento</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Duração</th>
                        <th>Pacientes</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $shift)
                    <tr>
                        <td>{{ $shift->start_time->format('d/m/Y') }}</td>
                        <td>{{ $shift->department }}</td>
                        <td>{{ $shift->start_time->format('H:i') }}</td>
                        <td>{{ $shift->end_time ? $shift->end_time->format('H:i') : '-' }}</td>
                        <td>
                            @if($shift->end_time)
                                {{ $shift->duration }}h
                            @else
                                <span class="text-success">{{ $shift->duration }}h (ativo)</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $shift->patients->count() }} pacientes</span>
                        </td>
                        <td>
                            @switch($shift->status)
                                @case('active')
                                    <span class="badge bg-success">Ativo</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-secondary">Concluído</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-danger">Cancelado</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            <a href="{{ route('shifts.show', $shift) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Nenhum turno encontrado.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $shifts->links() }}
    </div>
</div>

<!-- Start Shift Modal -->
<div class="modal fade" id="startShiftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('shifts.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Iniciar Novo Turno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="department" class="form-label">Departamento *</label>
                        <input type="text" class="form-control" id="department" name="department" 
                               value="{{ auth()->user()->department }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="patient_ids" class="form-label">Pacientes Atribuídos (opcional)</label>
                        <select class="form-select" id="patient_ids" name="patient_ids[]" multiple>
                            @foreach(\App\Models\Patient::where('status', 'active')->get() as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->document_number }})</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Mantenha Ctrl pressionado para selecionar múltiplos pacientes</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas do Turno</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Observações sobre o turno..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Iniciar Turno</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
