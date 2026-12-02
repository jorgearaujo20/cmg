<div class="modal fade cmg-modal" id="pagamentoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="pagamentoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pagamentoVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-wallet"></i></span>
                    <span>Pagar Veículos</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-pagamento-veiculo">
                    <div class="row">

                        <div class="col-12">
                            <label for="lista-missao"><strong>Missão:</strong></label>
                            <ul class="list-unstyled" id="lista-missao">

                            </ul>
                        </div>

                        <div class="col-12 d-none" id="mensagem-planejamento">
                            <div class="alert alert-warning" role="alert" id="mesagem-descricao">

                            </div>
                        </div>

                        <div class="col-12">
                            <div class="table-responsive cmg-table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Veículo</th>
                                            <th>Tipo Locação</th>
                                            <th class="text-center">Km Saída</th>
                                            <th>Motorista</th>
                                            <th class="text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-pagamento-veiculo"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--primary">Pagamento</button>
                </form>
            </div>
        </div>
    </div>
</div>