<div class="modal fade cmg-modal" id="pagarVeiculoOsMissaoModal" tabindex="-1" role="dialog" aria-labelledby="pagarVeiculoOsMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="pagarVeiculoOsMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fa fa-credit-card"></i></span>
                    <span>
                        Pagamento de veículo da O.S
                        <small class="cmg-modal__subtitle">Confirme o KM de saída e o giroflex</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="cmg-section cmg-section--muted">
                    <div class="row">
                        <div class="col-6 cmg-field">
                            <span class="cmg-field__label">Motorista</span>
                            <p class="cmg-field__value" id="os-pagamento-motorista" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></p>
                        </div>
                        <div class="col-6 cmg-field">
                            <span class="cmg-field__label">Veículo</span>
                            <p class="cmg-field__value" id="os-pagamento-veiculo"></p>
                        </div>
                        <div class="col-6 cmg-field">
                            <span class="cmg-field__label">Tipo de abastecimento</span>
                            <p class="cmg-field__value" id="os-pagamento-abastecimento"></p>
                        </div>
                        <div class="col-6 cmg-field">
                            <span class="cmg-field__label">Situação de sinistro</span>
                            <p class="cmg-field__value" id="os-pagamento-sinistro"></p>
                        </div>
                    </div>
                </div>

                <form id="form-pagar-veiculo-os">
                    <input type="hidden" id="pagar-veiculo-id-os" name="id_os">

                    <div class="cmg-table-wrap" style="margin-bottom: 16px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">KM saída</th>
                                    <th class="text-center">Giroflex</th>
                                </tr>
                            </thead>
                            <tbody id="lista-pagar-veiculo-os"></tbody>
                        </table>
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn cmg-btn cmg-btn--primary">
                            <i class="fa fa-check"></i> Pagar veículo
                        </button>
                    </div>
                </form>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
            </div>

        </div>
    </div>
</div>
