<div class="modal fade" id="devolucaoIndividualVeiculoMissaoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      
      <!-- Cabeçalho do Modal -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
          <i class="fas fa-car me-2"></i>Devolução de Veículo
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Corpo do Modal -->
      <div class="modal-body">
        
        <!-- Card de Informações do Veículo -->
        <div class="card border-light mb-4 shadow-sm">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex align-items-center mb-2">
                  <i class="fas fa-id-card text-muted me-2"></i>
                  <small class="text-muted">Placa</small>
                </div>
                <h6 class="fw-bold text-primary">PkP4367</h6>
              </div>
              
              <div class="col-md-6">
                <div class="d-flex align-items-center mb-2">
                  <i class="fas fa-car text-muted me-2"></i>
                  <small class="text-muted">Modelo</small>
                </div>
                <h6 class="fw-bold">FORD/KA</h6>
              </div>

              <div class="col-md-6">
                <div class="d-flex align-items-center mb-2">
                  <i class="fas fa-user text-muted me-2"></i>
                  <small class="text-muted">Motorista</small>
                </div>
                <h6 class="fw-bold">SD - ANDERSON BRITTO DA SILVA</h6>
                <small class="text-muted">
                  <i class="fas fa-phone me-1"></i>71992350857
                </small>
              </div>

              <div class="col-md-6">
                <div class="d-flex align-items-center mb-2">
                  <i class="fas fa-tag text-muted me-2"></i>
                  <small class="text-muted">Tipo de Serviço</small>
                </div>
                <span class="badge bg-info text-dark">SERVICO ORDINÁRIO</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Formulário de Devolução -->
        <form id="formDevolucao">
          <div class="row g-3">
            
            <!-- Quilometragem -->
            <div class="col-md-6">
              <label class="form-label">
                <i class="fas fa-tachometer-alt me-1"></i>KM de Saída
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light">
                  <i class="fas fa-arrow-up text-success"></i>
                </span>
                <input type="text" class="form-control bg-light" value="154110" readonly>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold">
                <i class="fas fa-tachometer-alt me-1"></i>KM de Chegada *
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light">
                  <i class="fas fa-arrow-down text-primary"></i>
                </span>
                <input type="number" class="form-control" placeholder="Informe a quilometragem" required>
              </div>
              <small class="text-muted">A quilometragem deve ser maior que a de saída</small>
            </div>

            <!-- Giroflex -->
            <div class="col-12">
              <label class="form-label">
                <i class="fas fa-light-emergency me-1"></i>Estado do Giroflex
              </label>
              <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="giroflex" id="giroflexOk" checked>
                <label class="btn btn-outline-success" for="giroflexOk">
                  <i class="fas fa-check me-1"></i>OK
                </label>
                
                <input type="radio" class="btn-check" name="giroflex" id="giroflexDanificado">
                <label class="btn btn-outline-warning" for="giroflexDanificado">
                  <i class="fas fa-exclamation-triangle me-1"></i>Danificado
                </label>
                
                <input type="radio" class="btn-check" name="giroflex" id="semGiroflex">
                <label class="btn btn-outline-secondary" for="semGiroflex">
                  <i class="fas fa-times me-1"></i>Sem Giroflex
                </label>
              </div>
            </div>

            <!-- Observações -->
            <div class="col-12">
              <label class="form-label">
                <i class="fas fa-clipboard-check me-1"></i>Observações
              </label>
              <textarea class="form-control" rows="3" placeholder="Adicione observações sobre a devolução..."></textarea>
            </div>
          </div>
        </form>
      </div>

      <!-- Rodapé do Modal -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>Cancelar
        </button>
        <button type="submit" form="formDevolucao" class="btn btn-primary">
          <i class="fas fa-check-circle me-1"></i>Confirmar Devolução
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Adicionar CSS para melhorias visuais -->
<style>
.modal-content {
  border-radius: 12px;
  overflow: hidden;
}

.card {
  border-radius: 10px;
  border: 1px solid #e0e0e0;
}

.input-group-text {
  border-radius: 8px 0 0 8px;
}

.btn-group .btn {
  border-radius: 6px !important;
  margin: 0 2px;
}

.badge {
  font-size: 0.9em;
  padding: 6px 12px;
  border-radius: 20px;
}

.form-label {
  font-weight: 500;
  color: #495057;
}

/* Estilo para os botões de rádio quando selecionados */
.btn-check:checked + .btn-outline-success {
  background-color: #198754;
  color: white;
}

.btn-check:checked + .btn-outline-warning {
  background-color: #ffc107;
  color: black;
}

.btn-check:checked + .btn-outline-secondary {
  background-color: #6c757d;
  color: white;
}
</style>

<!-- Incluir Font Awesome para ícones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">