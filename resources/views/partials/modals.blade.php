<!-- Start Shift Modal -->
<div class="modal fade" id="startShiftModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('shifts.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Iniciar Turno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="department" class="form-label">Departamento</label>
                        <input type="text" class="form-control" id="department" name="department" 
                               value="{{ auth()->user()->department }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas (opcional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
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

<!-- QR Scan Modal -->
<div class="modal fade" id="qrScanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ler Código QR</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="qr_code" class="form-label">Código QR</label>
                    <input type="text" class="form-control" id="qr_code" placeholder="Digite ou escaneie o código QR">
                </div>
                <div class="text-center">
                    <button type="button" class="btn btn-primary" onclick="accessPatient()">
                        <i class="fas fa-search me-2"></i> Aceder ao Paciente
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Vital Signs Modal -->
<div class="modal fade" id="vitalSignsQuickModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registar Sinais Vitais</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="quickVitalForm">
                    <div class="mb-3">
                        <label for="patient_select" class="form-label">Selecionar Paciente</label>
                        <select class="form-select" id="patient_select" name="patient_id" required>
                            <option value="">Selecionar paciente...</option>
                            @foreach(\App\Models\Patient::where('status', 'active')->get() as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->document_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="temperature" class="form-label">Temperatura (°C)</label>
                            <input type="number" step="0.1" class="form-control" name="temperature" min="30" max="45">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="heart_rate" class="form-label">Freq. Cardíaca (bpm)</label>
                            <input type="number" class="form-control" name="heart_rate" min="30" max="200">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="systolic" class="form-label">Pressão Sistólica</label>
                            <input type="number" class="form-control" name="systolic" min="60" max="250">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="diastolic" class="form-label">Pressão Diastólica</label>
                            <input type="number" class="form-control" name="diastolic" min="40" max="150">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="oxygen_saturation" class="form-label">Saturação O2 (%)</label>
                        <input type="number" class="form-control" name="oxygen_saturation" min="70" max="100">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="saveQuickVitals()">Registar</button>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Modal -->
<div class="modal fade" id="emergencyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-ambulance me-2"></i> Situação de Emergência
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="emergencyForm">
                    <div class="mb-3">
                        <label for="emergency_patient" class="form-label">Paciente</label>
                        <select class="form-select" id="emergency_patient" name="patient_id" required>
                            <option value="">Selecionar paciente...</option>
                            @foreach(\App\Models\Patient::where('status', 'active')->get() as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->document_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="emergency_type" class="form-label">Tipo de Emergência</label>
                        <select class="form-select" id="emergency_type" name="emergency_type" required>
                            <option value="">Selecionar...</option>
                            <option value="cardiac_arrest">Paragem Cardíaca</option>
                            <option value="respiratory_failure">Insuficiência Respiratória</option>
                            <option value="severe_bleeding">Hemorragia Severa</option>
                            <option value="allergic_reaction">Reação Alérgica</option>
                            <option value="other">Outro</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="emergency_description" class="form-label">Descrição da Emergência</label>
                        <textarea class="form-control" id="emergency_description" name="description" rows="4" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="reportEmergency()">
                    <i class="fas fa-exclamation-triangle me-2"></i> Reportar Emergência
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function accessPatient() {
    const code = document.getElementById('qr_code').value;
    if (code) {
        window.location.href = `/patient/access/${code}`;
    } else {
        alert('Por favor, insira o código QR');
    }
}

function saveQuickVitals() {
    const form = document.getElementById('quickVitalForm');
    const formData = new FormData(form);
    
    const patientId = formData.get('patient_id');
    if (!patientId) {
        alert('Por favor, selecione um paciente');
        return;
    }
    
    // Create vital signs object
    const vitalSigns = {};
    ['temperature', 'heart_rate', 'systolic', 'diastolic', 'oxygen_saturation'].forEach(field => {
        const value = formData.get(field);
        if (value) vitalSigns[field] = value;
    });
    
    // Submit to backend
    fetch(`/patients/${patientId}/records`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            type: 'vital_signs',
            title: 'Sinais Vitais',
            description: 'Sinais vitais registados via dashboard',
            vital_signs: vitalSigns
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Sinais vitais registados com sucesso!');
            location.reload();
        } else {
            alert('Erro ao registar sinais vitais');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao registar sinais vitais');
    });
}

function reportEmergency() {
    const form = document.getElementById('emergencyForm');
    const formData = new FormData(form);
    
    fetch('/emergency/report', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Emergência reportada! Equipa médica notificada.');
            location.reload();
        } else {
            alert('Erro ao reportar emergência');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao reportar emergência');
    });
}
</script>
