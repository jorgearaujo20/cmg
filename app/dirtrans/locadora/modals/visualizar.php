<!-- Modal Premium - Visão Detalhada da Locadora -->
<div class="modal fade" id="visualizarModal" tabindex="-1" role="dialog" aria-labelledby="visualizarTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content card-logistics border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            
            <div class="modal-header card-header-logistics border-0 d-flex align-items-center" style="background: var(--logistics-dark, #0a0a0a); padding: 1.25rem 1.5rem;">
                <h5 class="modal-title font-weight-bold text-white mb-0" id="visualizarTitle" style="font-size: 1.1rem;">
                    <i class="fas fa-file-signature mr-2 text-primary"></i> Detalhes do Contrato
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; text-shadow: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- O font-size:12px foi removido. A tipografia agora é herdada do design premium -->
            <div class="modal-body p-4" id="lista-dados" style="background-color: var(--logistics-bg, #f9fafb);">
                <!-- Esqueleto de Carregamento Inicial -->
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2 mb-0 font-weight-bold" style="font-size: 0.85rem;">Carregando dados da frota...</p>
                </div>
            </div>
            
            <div class="modal-footer border-0" style="background-color: #ffffff; padding: 1rem 1.5rem;">
                <button type="button" class="btn btn-logistics btn-logistics-outline font-weight-bold" data-dismiss="modal">
                    Fechar
                </button>                
            </div>
        </div>
    </div>
</div>