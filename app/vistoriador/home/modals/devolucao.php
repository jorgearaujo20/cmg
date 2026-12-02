<style>
    .Modal-Devolucao-Premium .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        background: #ffffff;
    }
    .Modal-Devolucao-Premium .modal-header {
        border-bottom: 1px solid #f1f5f9;
        padding: 20px 24px;
        background: #ffffff;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }
    .Modal-Devolucao-Premium .modal-title {
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -0.3px;
    }
    .Modal-Devolucao-Premium .close-premium {
        background: #f1f5f9;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        color: #64748b;
    }
    .Modal-Devolucao-Premium .close-premium:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .Modal-Devolucao-Premium .modal-body {
        background-color: #f8fafc;
        padding: 24px;
    }
    
    /* Wrapper interno onde o PHP irá renderizar os campos dinâmicos (KM, Checklist, Combustível, etc.) */
    .Fields-Container-Premium {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
    }
    
    .Modal-Devolucao-Premium .modal-footer {
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
        padding: 16px 24px;
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
        gap: 8px; /* Controla o espaçamento entre os botões de forma moderna */
    }
    .btn-premium-action {
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }
</style>

<div class="modal fade Modal-Devolucao-Premium" id="devolucaoIndividualVeiculoMissaoModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="devolucaoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            
            <form id="form-devolucao-individual-veiculo" class="margin-0" style="margin: 0;">
                
                <div class="modal-header d-flex align-items-center justify-content-between">
                    <h5 class="modal-title" id="devolucaoVeiculoMissaoTitle">
                        <i class="fas fa-clipboard-check text-warning mr-2"></i> Concluir Devolução do Veículo
                    </h5>
                    <button type="button" class="close-premium" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-12">
                                
                                <div class="Fields-Container-Premium shadow-sm" id="devolucao-individual-veiculo">
                                    </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary btn-premium-action" data-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning btn-premium-action shadow-sm" style="box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">
                        <i class="fas fa-check-circle mr-1"></i> Confirmar Recebimento
                    </button>
                </div>
                
            </form>

        </div>
    </div>
</div>