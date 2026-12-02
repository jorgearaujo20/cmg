<style>
    /* ✨ Customização e Suavização da Janela Modal */
    #pesquisaPersonalizadaModal .modal-content {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.1), 0 10px 10px -5px rgba(15, 23, 42, 0.04) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    /* Cabeçalho Minimalista e Sofisticado (Substituindo o bg-info padrão) */
    #pesquisaPersonalizadaModal .modal-header-premium {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 16px 24px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #pesquisaPersonalizadaModal .modal-title-premium {
        font-size: 15px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Botão de fechar elegante */
    #pesquisaPersonalizadaModal .close-premium {
        background: transparent;
        border: none;
        color: #64748b;
        font-size: 20px;
        cursor: pointer;
        transition: color 0.2s;
    }
    #pesquisaPersonalizadaModal .close-premium:hover {
        color: #0f172a;
    }

    /* Corpo do Formulário e Espaçamentos */
    #pesquisaPersonalizadaModal .modal-body {
        padding: 24px !important;
    }
    #pesquisaPersonalizadaModal .form-group label {
        font-size: 12px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        margin-bottom: 6px !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Inputs Modernos com foco magnético */
    #pesquisaPersonalizadaModal .form-control-premium {
        height: 42px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 0 14px !important;
        transition: all 0.2s ease;
        width: 100%;
    }
    #pesquisaPersonalizadaModal .form-control-premium:focus {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
    }

    /* Rodapé Limpo e Alinhamento do Botão Principal */
    #pesquisaPersonalizadaModal .modal-footer-premium {
        background: #f8fafc !important;
        border-top: 1px solid #e2e8f0 !important;
        padding: 16px 24px !important;
        display: flex;
        justify-content: flex-end;
    }
    #pesquisaPersonalizadaModal .btn-submit-premium {
        background: #4f46e5 !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        height: 42px;
        padding: 0 24px;
        border-radius: 8px !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    #pesquisaPersonalizadaModal .btn-submit-premium:hover {
        background: #4338ca !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.3);
    }
</style>

<div class="modal fade cmg-modal" id="pesquisaPersonalizadaModal" tabindex="-1" role="dialog" aria-labelledby="pesquisaPersonalizadaTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header-premium">
                <h5 class="modal-title-premium" id="pesquisaPersonalizadaTitle">
                    <i class="fas fa-sliders-h" style="color: #4f46e5;"></i> Filtros Avançados
                </h5>
                <button type="button" class="close-premium" data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="form-pesquisa-personalizada-os">
                <div class="modal-body">
                    <div class="row g-3">
                        
                        <div class="col-12 mb-3">
                            <div class="form-group">
                                <label for="inputPesquisaSolicitacao">Solicitante ou Número O.S</label>
                                <input type="text" class="form-control-premium" id="inputPesquisaSolicitacao" name="solicitante" placeholder="Ex: DT-24, Diretoria ou Operador">
                            </div>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="inputPesquisaDataIn">Data Inicial</label>
                                        <input type="date" class="form-control-premium" id="inputPesquisaDataIn" name="data_in">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="inputPesquisaDataOut">Data Final</label>
                                        <input type="date" class="form-control-premium" id="inputPesquisaDataOut" name="data_out">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 mb-2">
                            <div class="form-group">
                                <label for="inputPesquisaCidade">Filtro por Cidade Alvo</label>
                                <select class="form-control-premium select-cidade-os" id="inputPesquisaCidade" name="cidade">
                                    </select>
                            </div>
                        </div>
                        
                        <div class="col-12 mt-2">
                            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; display: flex; gap: 8px; align-items: flex-start;">
                                <i class="fas fa-info-circle" style="color: #16a34a; margin-top: 2px; font-size: 13px;"></i>
                                <span style="font-size: 11.5px; font-weight: 600; color: #166534; line-height: 1.4;">
                                    Você pode preencher apenas um campo ou combinar múltiplos filtros para gerar um relatório de impressão sob medida.
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                
                <div class="modal-footer-premium">
                    <button type="submit" class="btn-submit-premium">
                        <i class="fas fa-search"></i> Aplicar Filtros
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>