@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestão de Pacientes</h1>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Novo Paciente
    </a>
</div>

<!-- Search and Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('patients.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Pesquisar por nome ou documento..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">Todos os Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Ativo</option>
                        <option value="discharged" {{ request('status') == 'discharged' ? 'selected' : '' }}>Alta</option>
                        <option value="transferred" {{ request('status') == 'transferred' ? 'selected' : '' }}>Transferido</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="department">
                        <option value="">Todos os Departamentos</option>
                        <option value="cardiologia">Cardiologia</option>
                        <option value="neurologia">Neurologia</option>
                        <option value="pediatria">Pediatria</option>
                        <option value="emergencia">Emergência</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i> Pesquisar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Patients Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Documento</th>
                        <th>Idade</th>
                        <th>Admissão</th>
                        <th>Status</th>
                        <th>QR Code</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                    <tr>
                        <td>
                            <strong>{{ $patient->name }}</strong><br>
                            <small class="text-muted">{{ $patient->gender == 'male' ? 'Masculino' : ($patient->gender == 'female' ? 'Feminino' : 'Outro') }}</small>
                        </td>
                        <td>{{ $patient->document_number }}</td>
                        <td>{{ $patient->age }} anos</td>
                        <td>{{ $patient->admission_date->format('d/m/Y H:i') }}</td>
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
                        <td>
                            @if($patient->qrCode)
                                <span class="badge bg-primary">
                                    <i class="fas fa-qrcode"></i> Gerado
                                </span>
                            @else
                                <span class="badge bg-secondary">Pendente</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($patient->qrCode)
                                <a href="{{ route('patients.wristband', $patient) }}" class="btn btn-sm btn-outline-info" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                @endif
                                <form action="{{ route('patients.destroy', $patient) }}" method="POST" style="display:inline-block;" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir este paciente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-user-injured fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Nenhum paciente encontrado.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $patients->links() }}
    </div>
</div>
@endsection
