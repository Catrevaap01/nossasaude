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
                    <div class="mb-3">
                        <label for="observations" class="form-label">Observações Adicionais</label>
                        <textarea class="form-control" id="observations" name="observations" rows="3"></textarea>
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
