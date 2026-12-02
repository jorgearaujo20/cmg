<style>
/* Estilos para o modal de férias */
.periodo-modal-item.table-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

/* Badges de status */
.status-badge-modal {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
}

/* Switch customizado para períodos aprovados */
.custom-switch .custom-control-input:checked:disabled ~ .custom-control-label::before {
    background-color: #28a745;
    border-color: #28a745;
    opacity: 0.6;
}

.custom-switch .custom-control-input:disabled ~ .custom-control-label::before {
    background-color: #e9ecef;
    border-color: #adb5bd;
}

/* Indicador visual para períodos já aprovados */
.periodo-modal-item .text-success {
    color: #198754 !important;
}

/* Ícones nos badges */
.status-badge-modal .bi {
    font-size: 0.7rem;
    vertical-align: baseline;
}

/* Estilo complementar para identificação do militar */
.servidor-card-banner {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-left: 4px solid #007bff;
}

/* Tabela de períodos: ocupa toda a largura do card sem scroll lateral */
#visualPlanoFeriasMissaoModal .tabela-periodos {
    width: 100%;
    table-layout: auto;
}
#visualPlanoFeriasMissaoModal .tabela-periodos th,
#visualPlanoFeriasMissaoModal .tabela-periodos td {
    vertical-align: middle;
    padding: 0.6rem 0.75rem;
    white-space: nowrap;
}
/* Coluna do intervalo de datas pode quebrar linha em telas menores */
#visualPlanoFeriasMissaoModal .tabela-periodos td:nth-child(2) {
    white-space: normal;
}
/* "gap" do Bootstrap 5 não existe no Bootstrap 4 */
#visualPlanoFeriasMissaoModal .tabela-periodos .gap-2 {
    gap: 0.5rem;
}
</style>

<div class="modal fade" id="visualPlanoFeriasMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualPlanoFeriasMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualPlanoFeriasMissaoTitl">Detalhes Plano de Férias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size: 14px;">

                <!-- Container principal -->
                <div class="container-fluid">

                    <!-- Destaque: Sigla e Nome Completo do Funcionário -->
                    <div class="servidor-card-banner p-3 mb-3 rounded shadow-sm d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase font-weight-bold d-block">Militar</span>
                            <h5 class="text-dark font-weight-bold mb-0" id="modal-servidor-nome-display">Carregando dados...</h5>
                        </div>
                        <div id="setor-efetivo">
                            
                        </div>
                    </div>

                    <!-- Dados principais em formato de cartões -->
                    <div class="row mb-4">
                        <!-- Ano -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white py-2" style="font-size: 12px;">
                                    <i class="bi bi-calendar"></i> Período
                                </div>
                                <div class="card-body p-2 text-center">
                                    <h5 class="card-title mb-0 text-info" id="modal-periodo-display"></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Dias -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-success h-100">
                                <div class="card-header bg-success text-white py-2" style="font-size: 12px;">
                                    <i class="bi bi-clock"></i> Dias
                                </div>
                                <div class="card-body p-2 text-center">
                                    <h5 class="card-title mb-0 text-success" id="modal-dias-display"></h5>
                                </div>
                            </div>
                        </div>

                        <!-- Efetivado -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-info h-100">
                                <div class="card-header bg-info text-white py-2" style="font-size: 12px;">
                                    <i class="bi bi-person-check"></i> Data Praça
                                </div>
                                <div class="card-body p-2 text-center">
                                    <h6 class="card-title mb-0" id="modal-efetivado-display"></h6>
                                </div>
                            </div>
                        </div>

                        <!-- Setor -->
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card border-warning h-100">
                                <div class="card-header bg-warning text-white py-2" style="font-size: 12px;">
                                    <i class="bi bi-building"></i> Setor
                                </div>
                                <div class="card-body p-2 text-center">
                                    <h6 class="card-title mb-0" id="modal-setor-display">
                                        <span class="badge bg-warning text-dark"></span>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabela de períodos -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-calendar-range"></i> Períodos Solicitados</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm mb-0 tabela-periodos">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 12%;">Opção</th>
                                            <th>Período (Início → Fim)</th>
                                            <th class="text-center" style="width: 14%;">Status</th>
                                            <th class="text-center" style="width: 12%;">Aprovar</th>
                                            <th class="text-center" style="width: 10%;">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-periodos-body">
                                        <!-- Períodos serão inseridos aqui -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Resumo de seleção -->
                    <div class="alert alert-info py-2 mb-4" id="modal-resumo-selecao" style="display: none; font-size: 13px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-info-circle"></i>
                                <strong>Selecionado:</strong>
                                <span id="modal-contador-selecionados">0</span> de
                                <span id="modal-total-periodos">0</span> períodos
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="limparSelecoesModal()">
                                <i class="bi bi-x-circle"></i> Limpar
                            </button>
                        </div>
                    </div>

                    <!-- Botões de ação -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between" id="modal-btn-excluir-plano-ferias">
                                <button type="button" class="btn btn-outline-danger btn-sm" id="modal-btn-excluir-tudo">
                                    <i class="bi bi-trash"></i> Excluir Todos os Dados
                                </button>
                                <button type="button" class="btn btn-success btn-sm" id="btn-aprovar-selecionados">
                                    <i class="bi bi-check-circle"></i> Aprovar Selecionados
                                </button>
                            </div>
                        </div>
                    </div>

                </div><!-- container-fluid -->

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>