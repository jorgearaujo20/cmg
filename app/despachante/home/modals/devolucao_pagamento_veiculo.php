<div class="modal fade cmg-modal" id="devolucaoIndividualVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="devolucaoVeiculoMissaoTitle" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 950px;">
        <div class="modal-content">

            <form id="form-devolucao-individual-veiculo" novalidate>

                <input type="hidden" class="id_os_modal_devolucao" name="id_os">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="devolucaoVeiculoMissaoTitle">
                        <span class="cmg-modal__icon"><i class="fa fa-reply"></i></span>
                        <span>
                            Devolução de veículo de missão
                            <small class="cmg-modal__subtitle">Confira a saída e registre o hodômetro de chegada</small>
                        </span>
                    </h5>
                </div>

                <div class="modal-body cmg-modal__body--scroll" style="background: var(--surface-2);">
                    <div class="row">
                        <div class="col-12" id="devolucao-individual-veiculo" style="margin-bottom: 16px;"></div>
                        <div class="col-12 col-sm-6" id="btn-devolucao-individual-veiculo"></div>
                        <div class="col-12 col-sm-6" id="btn-descricao-problema-veiculo"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--gold">
                        <i class="fa fa-check-circle"></i> Confirmar devolução
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
