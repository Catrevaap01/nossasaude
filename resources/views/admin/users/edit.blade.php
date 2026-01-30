@extends('layouts.app')

@section('title', 'Editar Utilizador')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Utilizador: {{ $user->name }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Nova Senha (deixe em branco para manter)</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Função *</label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="">Selecionar...</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                                <option value="doctor" {{ old('role', $user->role) == 'doctor' ? 'selected' : '' }}>Médico</option>
                                <option value="nurse" {{ old('role', $user->role) == 'nurse' ? 'selected' : '' }}>Enfermeiro</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="professional_id" class="form-label">ID Profissional *</label>
                            <input type="text" class="form-control @error('professional_id') is-invalid @enderror" 
                                   id="professional_id" name="professional_id" value="{{ old('professional_id', $user->professional_id) }}" required>
                            @error('professional_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                       <div class="mb-3">
                        <label for="department" class="form-label">Departamento *</label>
                        <select class="form-control @error('department') is-invalid @enderror" 
                            id="department" name="department" required>
                        <option value="">-- Selecione o Departamento --</option>
                        <option value="Medicina Geral">Medicina Geral</option>
                        <option value="neurologia">Neurologia</option>
                        <option value="Pediatria">Pediatria</option>
                        <option value="Ginecologia e Obstetrícia">Ginecologia e Obstetrícia</option>
                        <option value="Cirurgia Geral">Cirurgia Geral</option>
                        <option value="Ortopedia e Traumatologia">Ortopedia e Traumatologia</option>
                        <option value="Neurologia">Neurologia</option>
                        <option value="Cardiologia">Cardiologia</option>
                        <option value="Oncologia">Oncologia</option>
                        <option value="Dermatologia">Dermatologia</option>
                        <option value="Psiquiatria">Psiquiatria</option>
                        <option value="Oftalmologia">Oftalmologia</option>
                        <option value="Otorrinolaringologia (ORL)">Otorrinolaringologia (ORL)</option>
                        <option value="Urologia">Urologia</option>
                        <option value="Anestesiologia">Anestesiologia</option>
                        <option value="Radiologia / Imagiologia">Radiologia / Imagiologia</option>
                        <option value="Laboratório de Análises Clínicas">Laboratório de Análises Clínicas</option>
                        <option value="Farmácia">Farmácia</option>
                        <option value="Urgência / Emergência">Urgência / Emergência</option>
                        <option value="Cuidados Intensivos (UCI)">Cuidados Intensivos (UCI)</option>
                        <option value="Estomatologia (Dentária)">Estomatologia (Dentária)</option>
                        <option value="Fisioterapia e Reabilitação">Fisioterapia e Reabilitação</option>
                        <option value="Nutrição e Dietética">Nutrição e Dietética</option>
                        <option value="Epidemiologia / Saúde Pública">Epidemiologia / Saúde Pública</option>
                        <option value="Administração Hospitalar">Administração Hospitalar</option>
                        <option value="Serviço Social">Serviço Social</option>
                        <option value="Hematologia">Hematologia</option>
                        <option value="Nefrologia / Diálise">Nefrologia / Diálise</option>
                        <option value="Serviços de Enfermagem">Serviços de Enfermagem</option>
                    </select>
                    @error('department')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <select class="form-select" id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', $user->is_active) ? 'selected' : '' }}>Ativo</option>
                                <option value="0" {{ !old('is_active', $user->is_active) ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Atualizar Utilizador
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
