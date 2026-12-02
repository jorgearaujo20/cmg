<!-- Modal Premium - Visão Detalhada dos Veículos Locados -->
<div class="modal fade" id="detailsCarModal" tabindex="-1" role="dialog" aria-labelledby="detailsCarTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content card-logistics border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            
            <div class="modal-header card-header-logistics border-0 d-flex align-items-center" style="background: var(--logistics-dark, #0a0a0a); padding: 1.25rem 1.5rem;">
                <h5 class="modal-title font-weight-bold text-white mb-0" id="detailsCarTitle" style="font-size: 1.1rem;">
                    <i class="fas fa-truck-loading mr-2 text-primary"></i> Rastreador de Ativos: Veículos Locados
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; text-shadow: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-0" style="background-color: var(--logistics-bg, #f9fafb);">
                <div class="table-responsive">
                    <table class="table table-logistics table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Veículo / Frota</th>
                                <th>Locadora</th>
                                <th>Nº Contrato</th>
                                <th>Data Entrada</th>
                                <th>Data Saída</th>
                                <th>Dias</th>
                                <th>Valor Operacional</th>
                            </tr>
                        </thead>
                        <tbody id="details-car-leased">
                            <!-- O jQuery/Axios injetará o HTML dinâmico com os dados do JSON aqui -->
                        </tbody>
                    </table>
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