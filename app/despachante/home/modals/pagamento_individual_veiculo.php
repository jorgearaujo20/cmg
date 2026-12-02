<div class="modal fade cmg-modal" id="pagamentoIndividualVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="pagamentoVeiculoMissaoTitle" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 950px;">
        <div class="modal-content">

            <form id="form-pagamento-individual-veiculo" novalidate>

                <input type="hidden" id="local_emprestimo" name="local_emprestimo">
                <input type="hidden" id="id_os_modal_pagamento_veiculo" name="id_os">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="pagamentoVeiculoMissaoTitle">
                        <span class="cmg-modal__icon"><i class="fa fa-credit-card"></i></span>
                        <span>
                            Pagamento individual de veículo
                            <small class="cmg-modal__subtitle">Informe o hodômetro, o deslocamento e o motorista designado</small>
                        </span>
                    </h5>
                </div>

                <div class="modal-body cmg-modal__body--scroll" style="background: var(--surface-2);">
                    <div class="row">
                        <div class="col-12" id="pagamento-individual-veiculo"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn cmg-btn cmg-btn--primary">
                        <i class="fa fa-check-circle"></i> Efetivar pagamento
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
