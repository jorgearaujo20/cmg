<div class="modal fade" id="modalVisualizarMultas" tabindex="-1" role="dialog" aria-labelledby="modalVisualizarMultasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.12);">
            
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 20px 24px; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title" id="modalVisualizarMultasLabel" style="font-weight: 700; color: #0f172a; font-size: 17px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-search-plus text-info"></i> Detalhes Completos da Infração <span class="badge bg-soft-info text-info border" id="view-id-display" style="font-size: 12px; font-weight: 700;"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true" style="font-size: 24px; color: #94a3b8;">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 24px; max-height: 75vh; overflow-y: auto; font-size: 13px; color: #334155;">
                <div id="loading-view-spinner" class="text-center py-5" style="display: none;">
                    <div class="loading"></div>
                    <span class="text-muted d-block mt-2">Buscando ficha de infração...</span>
                </div>

                <div id="view-modal-content-area">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <span class="view-label">ORD</span>
                            <div class="view-value" id="view-ord"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Empresa</span>
                            <div class="view-value fw-semibold" id="view-empresa"></div>
                        </div>
                        <div class="col-md-3">
                            <span class="view-label">Chegada NAI na DT</span>
                            <div class="view-value" id="view-chegada-nai"></div>
                        </div>
                        <div class="col-md-3">
                            <span class="view-label">Nº do Documento</span>
                            <div class="view-value" id="view-numero-doc"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <span class="view-label">Envio NAI pela DT</span>
                            <div class="view-value" id="view-envio-nai"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Setor Destino</span>
                            <div class="view-value" id="view-setor"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Nº Notificação</span>
                            <div class="view-value" id="view-notificacao"></div>
                        </div>
                    </div>

                    <hr class="view-divider">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <span class="view-label">Tipo de Infração</span>
                            <div class="view-value text-danger font-weight-bold" id="view-tipo-infracao"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Valor Cobrado</span>
                            <div class="view-value fw-bold text-success" id="view-valor"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Data Ocorrência</span>
                            <div class="view-value" id="view-data-infracao"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <span class="view-label">Veículo / Placa</span>
                            <div class="view-value text-uppercase fw-bold" id="view-placa"></div>
                        </div>
                        <div class="col-md-6">
                            <span class="view-label">Modelo</span>
                            <div class="view-value text-uppercase" id="view-modelo"></div>
                        </div>
                    </div>

                    <hr class="view-divider">

                    <div class="row mb-3">
                        <div class="col-md-2">
                            <span class="view-label">GRAD.</span>
                            <div class="view-value" id="view-grad"></div>
                        </div>
                        <div class="col-md-6">
                            <span class="view-label">Condutor Infrator</span>
                            <div class="view-value text-dark font-weight-bold" id="view-condutor"></div>
                        </div>
                        <div class="col-md-4">
                            <span class="view-label">Matrícula / Cadastro</span>
                            <div class="view-value" id="view-matricula"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <span class="view-label">Prazo de Resposta</span>
                            <div class="view-value" id="view-prazo-resposta"></div>
                        </div>
                        <div class="col-md-3">
                            <span class="view-label">Retorno da NAI</span>
                            <div class="view-value" id="view-retorno-nai"></div>
                        </div>
                        <div class="col-md-3">
                            <span class="view-label">Prazo Apresentação</span>
                            <div class="view-value" id="view-prazo-apresentacao"></div>
                        </div>
                        <div class="col-md-3">
                            <span class="view-label">Solicitou NIP?</span>
                            <div class="view-value" id="view-solicitou-nip"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <span class="view-label">Status Pagamento</span>
                            <div class="view-value" id="view-pagamento"></div>
                        </div>
                    </div>

                    <hr class="view-divider">

                    <div class="form-group mb-3">
                        <span class="view-label">Procedimentos (Parte 1)</span>
                        <div class="view-text-block" id="view-procedimentos"></div>
                    </div>
                    <div class="form-group mb-3">
                        <span class="view-label">Procedimentos (Parte 2)</span>
                        <div class="view-text-block" id="view-procedimentos2"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <span class="view-label">Observação Geral</span>
                            <div class="view-text-block" id="view-observacao"></div>
                        </div>
                        <div class="col-md-6 form-group">
                            <span class="view-label">Outros Detalhes</span>
                            <div class="view-text-block" id="view-outros"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 15px 24px; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn btn-danger id-gatilho-excluir" id="view-btn-excluir" data-id="" style="border-radius: 50px; padding: 8px 18px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);">
                        <i class="fas fa-trash-alt"></i> Excluir Registro
                    </button>
                    <button type="button" class="btn btn-warning text-dark id-gatilho-editar" id="view-btn-editar" data-id="" style="border-radius: 50px; padding: 8px 18px; font-weight: 700; font-size: 13px; background: #ffc107 !important; border: none; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15);">
                        <i class="fas fa-edit"></i> Editar Dados
                    </button>
                </div>

                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 24px; font-weight: 600; font-size: 13px;">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .view-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 5px;
    }
    .view-value {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 9px 12px;
        min-height: 38px;
        font-size: 13.5px;
        color: #1e293b;
        word-break: break-all;
    }
    .view-text-block {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px;
        min-height: 50px;
        font-size: 13px;
        color: #334155;
        white-space: pre-wrap;
    }
    .view-divider {
        border-top: 1px solid #f1f5f9;
        margin: 20px 0;
    }
    .font-weight-bold { font-weight: 700; }
</style>