<div class="modal fade cmg-modal" id="visualizacaoPagamentoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizacaoPagamentoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizacaoPagamentoVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-eye"></i></span>
                    <span>Visualização Veículos</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                    <div class="row">

                        <div class="col-12">
                            <label for="lista-missao"><strong>Missão:</strong></label>
                            <ul class="list-unstyled" id="lista-missao-visualizacao">

                            </ul>
                        </div>

                        <div class="col-12">
                            <div class="table-responsive cmg-table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Veículo</th>
                                            <th>Tipo Locação</th>
                                            <th>Motorista</th>
                                            <th class="text-center">Km Saída</th>
                                            <th class="text-center">Km Chegada</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-visualizacao-veiculo"></tbody>
                                </table>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>