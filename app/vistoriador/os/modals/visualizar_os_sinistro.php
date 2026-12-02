<style>
    .Modal-OS-Premium .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        background: #f8fafc;
    }
    .Modal-OS-Premium .modal-header {
        border-bottom: 1px solid #e2e8f0;
        padding: 22px 28px;
        background: #ffffff;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }
    .Modal-OS-Premium .modal-title {
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.4px;
    }
    .Modal-OS-Premium .close-premium {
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
    .Modal-OS-Premium .close-premium:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .OS-Header-Branding {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
    }
    .OS-Meta-Badge-Container {
        display: flex;
        align-items: center;
        background: #f1f5f9;
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
    }
    .Document-Grid-Premium {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-top: 16px;
    }
    @media (min-width: 768px) {
        .Document-Grid-Premium {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    .Document-Card-Link {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        color: #334155 !important;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .Document-Card-Link:hover {
        border-color: #6366f1;
        background-color: #f5f3ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.05);
    }
    .Document-Card-Link i {
        font-size: 20px;
        color: #6366f1;
    }
</style>

<div class="modal fade Modal-OS-Premium" id="visualizarOsModal" tabindex="-1" role="dialog" aria-labelledby="visualizarOsOficinaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarOsOficinaMissaoTitle">
                    <i class="fas fa-file-invoice text-muted mr-2"></i>Ordem de Serviço — Detalhes 
                </h5>
                <button type="button" class="close-premium" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4" style="font-size: 13px;">
                <input type="hidden" id="id_sinistro_os_oficina">

                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body bg-white p-4">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6 mb-3 mb-md-0">
                                <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Número da O.S.</span>
                                <div class="OS-Meta-Badge-Container">
                                    <span class="font-weight-bold text-info" style="font-size: 15px;">OF-<span id="visualNumeroOsOf">---</span>/<?= date('Y') ?></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <span class="d-block text-muted font-weight-bold mb-1" style="font-size: 11px; text-transform: uppercase;">Estado Atual da Frota</span>
                                <div id="situacao-preenchida-situacao-os">
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
                    <div class="card-body bg-white p-4" id="dinamico-dados-fluxo">
                        </div>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body bg-white p-4">
                        <span class="d-block text-muted font-weight-bold mb-2" style="font-size: 11px; text-transform: uppercase;">
                            <i class="fas fa-paperclip mr-1 text-primary"></i> Documentações e Anexos Vinculados
                        </span>
                        
                        <div class="Document-Grid-Premium" id="lista-preenchida-sinistro-veiculo-os">
                            </div>
                    </div>
                </div>

            </div>
            
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-danger font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px; font-size:13px;">
                    Fechar Painel
                </button>
            </div>
            
        </div>
    </div>
</div>