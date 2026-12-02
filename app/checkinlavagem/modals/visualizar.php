<div class="modal fade" id="modalVisualizarCheckin" tabindex="-1" role="dialog" aria-labelledby="modalVisualizarCheckinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mx-2 mx-sm-auto" role="document" style="max-width: 550px;">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15); overflow: hidden;">
            
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 18px 20px;">
                <h5 class="modal-title" id="modalVisualizarCheckinLabel" style="font-weight: 700; color: #0f172a; font-size: 16px; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-file-invoice text-info"></i> Ficha de Check-in 
                    
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none; background: transparent; border: none; opacity: 0.5;">
                    <span aria-hidden="true" style="font-size: 24px; color: #94a3b8;">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="padding: 20px; max-height: 75vh; overflow-y: auto; font-size: 14px; color: #334155;">
                
                <div id="view-loading-checkin" class="text-center py-4">
                    <div class="loading"></div>
                    <span class="text-muted d-block mt-2" style="font-size: 12px;">Buscando dados na Umbler...</span>
                </div>

                <div id="view-checkin-content" style="display: none;">
                    
                    <div style="margin-bottom: 15px;">
                        <small style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Veículo Identificado</small>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                            <span id="v-placa-modelo" style="font-weight: 700; color: #0f172a; text-transform: uppercase; font-size: 15px; display: block;"></span>
                        </div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <small style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Categoria do Fluxo</small>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                            <span id="v-categoria" style="font-weight: 600; color: #334155; text-transform: uppercase;"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-6" style="margin-bottom: 15px;">
                            <small style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Data de Entrada</small>
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 13px;" id="v-created"></div>
                        </div>
                        <div class="col-12 col-sm-6" style="margin-bottom: 15px;">
                            <small style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Responsável</small>
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 13px;" id="v-nome-efetivo"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; width: 100%;">
                
                <div class="container-botoes-mobile" style="display: flex; gap: 8px; width: 100%; max-width: max-content;">
                    <button type="button" class="btn btn-danger" id="btn-view-excluir" data-id="" style="border-radius: 50px; padding: 8px 16px; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 4px 12px rgba(231, 76, 60, 0.15); border: none;">
                        <i class="fas fa-trash-alt"></i> <span class="d-none d-sm-inline">Excluir</span>
                    </button>
                    <!-- <button type="button" class="btn btn-warning text-dark" id="btn-view-editar" data-id="" style="border-radius: 50px; padding: 8px 16px; font-weight: 700; font-size: 13px; background: #ffc107 !important; border: none; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.15);">
                        <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Editar</span>
                    </button> -->
                </div>

                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 20px; font-weight: 600; font-size: 13px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569;">
                    Fechar Ficha
                </button>
            </div>

        </div>
    </div>
</div>

<style>
    .bg-soft-info {
        background-color: rgba(52, 152, 219, 0.1) !important;
    }
    
    /* Media query nativo do Bootstrap para colapsar e esticar botões no Celular */
    @media (max-width: 576px) {
        .modal-footer {
            flex-direction: column-reverse !important;
            align-items: stretch !important;
        }
        .container-botoes-mobile {
            width: 100% !important;
            max-width: 100% !important;
        }
        .container-botoes-mobile button, .modal-footer > .btn-secondary {
            flex: 1 !important;
            justify-content: center !important;
            height: 44px !important; /* Área de clique confortável para o dedo (recomendações Apple/Google) */
        }
    }
</style>