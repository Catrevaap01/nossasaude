<!-- Vital Signs Modal -->
<div class="modal fade" id="vitalSignsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('patients.records.store', $patient) }}">
                @csrf
                <input type="hidden" name="type" value="vital_signs">
                <input type="hidden" name="title" value="Sinais Vitais via QR">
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
