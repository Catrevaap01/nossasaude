<div class="row">
    <div class="col-12">
        <h1 class="mb-4">
            <i class="fas fa-user-shield text-danger me-2"></i>
            Painel Administrativo
        </h1>
    </div>
</div>

<!-- Admin Statistics -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ \App\Models\User::where('role', 'doctor')->where('is_active', true)->count() }}</h4>
                        <p class="mb-0">Médicos Ativos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-md fa-2x"></i>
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
                        <h4>{{ \App\Models\User::where('role', 'nurse')->where('is_active', true)->count() }}</h4>
                        <p class="mb-0">Enfermeiros Ativos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-nurse fa-2x"></i>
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
                        <h4>{{ \App\Models\Patient::where('status', 'active')->count() }}</h4>
                        <p class="mb-0">Pacientes Ativos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-injured fa-2x"></i>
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
                            $activeShifts = \App\Models\Shift::where('status', 'active')->count();
                        @endphp
                        <h4>{{ $activeShifts }}</h4>
                        <p class="mb-0">Turnos Ativos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Actions -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ações Administrativas</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i> Cadastrar Médico
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i> Cadastrar Enfermeiro
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#workReportModal">
                            <i class="fas fa-chart-bar me-2"></i> Relatório de Trabalho
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-users-cog me-2"></i> Gerir Utilizadores
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Work Hours Summary -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resumo de Horas Trabalhadas (Este Mês)</h5>
            </div>
            <div class="card-body">
                @php
                    $currentMonth = now()->startOfMonth();
                    $doctorHours = \App\Models\Shift::whereHas('user', function($q) {
                        $q->where('role', 'doctor');
                    })->where('created_at', '>=', $currentMonth)
                    ->where('status', 'completed')
                    ->get()
                    ->sum(function($shift) {
                        return $shift->end_time ? $shift->start_time->diffInHours($shift->end_time) : 0;
                    });

                    $nurseHours = \App\Models\Shift::whereHas('user', function($q) {
                        $q->where('role', 'nurse');
                    })->where('created_at', '>=', $currentMonth)
                    ->where('status', 'completed')
                    ->get()
                    ->sum(function($shift) {
                        return $shift->end_time ? $shift->start_time->diffInHours($shift->end_time) : 0;
                    });
                @endphp
                
                <div class="row">
                    <div class="col-6 text-center">
                        <h3 class="text-primary">{{ $doctorHours }}h</h3>
                        <p class="mb-0">Médicos</p>
                    </div>
                    <div class="col-6 text-center">
                        <h3 class="text-success">{{ $nurseHours }}h</h3>
                        <p class="mb-0">Enfermeiros</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Utilizadores Recentes</h5>
            </div>
            <div class="card-body">
                @php
                    $recentUsers = \App\Models\User::latest()->limit(5)->get();
                @endphp
                
                @forelse($recentUsers as $user)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <small class="text-muted">
                                {{ ucfirst($user->role) }} - {{ $user->department }}
                            </small>
                        </div>
                        <div>
                            @if($user->is_active)
                                <span class="badge bg-success">Ativo</span>
                            @else
                                <span class="badge bg-secondary">Inativo</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Nenhum utilizador encontrado.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Turnos Ativos</h5>
            </div>
            <div class="card-body">
                @php
                    $activeShifts = \App\Models\Shift::with('user')
                        ->where('status', 'active')
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                
                @forelse($activeShifts as $shift)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $shift->user->name }}</strong><br>
                            <small class="text-muted">
                                {{ ucfirst($shift->user->role) }} - {{ $shift->department }}
                            </small>
                        </div>
                        <div>
                            <span class="badge bg-success">{{ $shift->duration }}h</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Nenhum turno ativo.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Work Report Modal -->
<div class="modal fade" id="workReportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Relatório de Trabalho</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reportForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Data Início</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Data Fim</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="role_filter" class="form-label">Filtrar por Função</label>
                        <select class="form-select" id="role_filter" name="role_filter">
                            <option value="">Todas as Funções</option>
                            <option value="doctor">Médicos</option>
                            <option value="nurse">Enfermeiros</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="department_filter" class="form-label">Filtrar por Departamento</label>
                        <select class="form-select" id="department_filter" name="department_filter">
                            <option value="">Todos os Departamentos</option>
                            <option value="neurologia">Neurologia</option>
                            <option value="Medicina Geral">Medicina Geral</option>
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
                    </div>
                </form>
                
                <div id="reportResults" class="mt-4" style="display: none;">
                    <h6>Resultados do Relatório</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Profissional</th>
                                    <th>Função</th>
                                    <th>Departamento</th>
                                    <th>Horas Trabalhadas</th>
                                    <th>Turnos</th>
                                </tr>
                            </thead>
                            <tbody id="reportTableBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary" onclick="generateReport()">Gerar Relatório</button>
                <button type="button" class="btn btn-success" onclick="exportReport()" style="display: none;" id="exportBtn">
                    <i class="fas fa-download me-2"></i> Exportar PDF
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function generateReport() {
    const formData = new FormData(document.getElementById('reportForm'));
    
    fetch('{{ route("admin.work-report") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        displayReportResults(data);
        document.getElementById('exportBtn').style.display = 'inline-block';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao gerar relatório');
    });
}

function displayReportResults(data) {
    const tbody = document.getElementById('reportTableBody');
    tbody.innerHTML = '';
    
    data.forEach(item => {
        const row = `
            <tr>
                <td>${item.name}</td>
                <td><span class="badge bg-${item.role === 'doctor' ? 'primary' : 'success'}">${item.role === 'doctor' ? 'Médico' : 'Enfermeiro'}</span></td>
                <td>${item.department}</td>
                <td><strong>${item.total_hours}h</strong></td>
                <td>${item.shift_count}</td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
    
    document.getElementById('reportResults').style.display = 'block';
}

function exportReport() {
    const formData = new FormData(document.getElementById('reportForm'));
    formData.append('export', 'pdf');
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.work-report") }}';
    form.target = '_blank';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfInput);
    
    // Add form data
    for (let [key, value] of formData.entries()) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    }
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}
</script>
