@extends('layouts.app')

@section('title', 'Novo Paciente')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Registar Novo Paciente</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('patients.store') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="gender" class="form-label">Género *</label>
                            <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                <option value="">Selecionar...</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Masculino</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Feminino</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Outro</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="birth_date" class="form-label">Data de Nascimento *</label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="document_number" class="form-label">Número do Documento *</label>
                            <input type="text" class="form-control @error('document_number') is-invalid @enderror" 
                                   id="document_number" name="document_number" value="{{ old('document_number') }}" required>
                            @error('document_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Telefone</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Morada</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="emergency_contact" class="form-label">Contacto de Emergência</label>
                        <input type="text" class="form-control @error('emergency_contact') is-invalid @enderror" 
                               id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact') }}">
                        @error('emergency_contact')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="allergies" class="form-label">Alergias</label>
                        <input type="text" class="form-control" id="allergies_input" 
                               placeholder="Digite as alergias separadas por vírgula">
                        <input type="hidden" name="allergies" id="allergies_hidden">
                        <div id="allergies_tags" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label for="medical_history" class="form-label">Histórico Médico</label>
                        <textarea class="form-control @error('medical_history') is-invalid @enderror" 
                                  id="medical_history" name="medical_history" rows="4">{{ old('medical_history') }}</textarea>
                        @error('medical_history')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="admission_date" class="form-label">Data de Admissão *</label>
                        <input type="datetime-local" class="form-control @error('admission_date') is-invalid @enderror" 
                               id="admission_date" name="admission_date" value="{{ old('admission_date', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('admission_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Registar Paciente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let allergies = [];

document.getElementById('allergies_input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        addAllergy();
    }
});

function addAllergy() {
    const input = document.getElementById('allergies_input');
    const allergy = input.value.trim();
    
    if (allergy && !allergies.includes(allergy)) {
        allergies.push(allergy);
        updateAllergiesDisplay();
        input.value = '';
    }
}

function removeAllergy(index) {
    allergies.splice(index, 1);
    updateAllergiesDisplay();
}

function updateAllergiesDisplay() {
    const container = document.getElementById('allergies_tags');
    const hidden = document.getElementById('allergies_hidden');
    
    container.innerHTML = allergies.map((allergy, index) => 
        `<span class="badge bg-secondary me-1 mb-1">
            ${allergy}
            <button type="button" class="btn-close btn-close-white ms-1" 
                    onclick="removeAllergy(${index})" style="font-size: 0.7em;"></button>
        </span>`
    ).join('');
    
    hidden.value = JSON.stringify(allergies);
}
</script>
@endsection
