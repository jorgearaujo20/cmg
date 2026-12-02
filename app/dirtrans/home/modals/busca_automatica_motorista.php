<style>
    /* ✨ Customização e Suavização da Janela Modal */
    #buscaAutomaticaMissaoModal .modal-content {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15) !important;
        background: #ffffff !important;
        overflow: hidden;
    }

    /* Cabeçalho Minimalista e Sofisticado (Substituindo o bg-info bruto) */
    #buscaAutomaticaMissaoModal .modal-header-premium {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 16px 20px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #buscaAutomaticaMissaoModal .modal-title-premium {
        font-size: 13.5px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Corpo da Janela */
    #buscaAutomaticaMissaoModal .modal-body {
        padding: 20px !important;
    }
    #buscaAutomaticaMissaoModal .form-group label {
        font-size: 11.5px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        margin-bottom: 6px !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Inputs Modernizados */
    #buscaAutomaticaMissaoModal .form-control-premium {
        height: 40px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 0 12px !important;
        transition: all 0.2s ease;
        width: 100%;
    }
    #buscaAutomaticaMissaoModal .form-control-premium:focus {
        background: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
        outline: none !important;
    }

    /* 🎯 Listas Suspensas de Busca Inteligente (Dropdown Autocomplete) */
    #buscaAutomaticaMissaoModal .autocomplete-list-cmg {
        position: absolute;
        z-index: 1050;
        width: 100%;
        max-height: 200px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.08), 0 4px 6px -2px rgba(15, 23, 42, 0.04);
        margin-top: 2px;
    }
    #buscaAutomaticaMissaoModal .autocomplete-list-cmg .list-group-item {
        border: none !important;
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    #buscaAutomaticaMissaoModal .autocomplete-list-cmg .list-group-item:hover {
        background-color: #f1f5f9;
        color: #4f46e5;
    }

    /* Rodapé e Botão Magnético */
    #buscaAutomaticaMissaoModal .modal-footer-premium {
        background: #f8fafc !important;
        border-top: 1px solid #e2e8f0 !important;
        padding: 12px 20px !important;
        display: flex;
        justify-content: flex-end;
    }
    #buscaAutomaticaMissaoModal .btn-insert-premium {
        background: #22c55e !important;
        color: #ffffff !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        height: 38px;
        padding: 0 20px;
        border-radius: 8px !important;
        border: none !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: uppercase;
    }
    #buscaAutomaticaMissaoModal .btn-insert-premium:hover {
        background: #16a34a !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(34, 197, 94, 0.3);
    }
</style>

<div class="modal fade cmg-modal" id="buscaAutomaticaMissaoModal" tabindex="-1" role="dialog" aria-labelledby="buscaAutomaticaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            
            <div class="modal-header-premium">
                <h5 class="modal-title-premium" id="buscaAutomaticaMissaoTitle">
                    <i class="fas fa-search-plus" style="color: #4f46e5;"></i> Vínculo Rápido
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: #64748b; font-size: 16px; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    
                    <input type="hidden" class="inputIdOs">
                    <input type="hidden" id="id-efetivo">
                    <input type="hidden" id="id-veiculo">

                    <div class="col-12">
                        <div class="form-group mb-3">
                            <label for="inputCadInserirDataOs">Data do Vínculo:</label>
                            <input type="date" class="form-control-premium" id="inputCadInserirDataOs" name="data">
                        </div>

                        <div class="form-group mb-3" style="position: relative;">
                            <label for="inputCadSeekMotoristaOs">Motorista / Condutor:</label>
                            <input type="text" class="form-control-premium" id="inputCadSeekMotoristaOs" placeholder="Pesquisar motorista...">
                            
                            <div class="list-group autocomplete-list-cmg" id="list-driver-select"></div>
                        </div>

                        <div class="form-group mb-2" style="position: relative;">
                            <label for="inputCadSeekVeiculoOs">Prefixo / Placa Viatura:</label>
                            <input type="text" class="form-control-premium" id="inputCadSeekVeiculoOs" placeholder="Pesquisar vtr / placa...">
                            
                            <div class="list-group autocomplete-list-cmg" id="list-veiculo-select"></div>
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="modal-footer-premium">
                <button type="button" class="btn-insert-premium" id="btn-insert-driver-car">
                    <i class="fas fa-plus-circle"></i> Inserir na OS
                </button>
            </div>            
            
        </div>
    </div>
</div>