<div class="modal fade cmg-modal" id="devolucaoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="devolucaoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="devolucaoVeiculoMissaoTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-undo"></i></span>
                    <span>Devolução Veículos</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-devolucao-veiculo">
                    <div class="row">

                        <div class="col-12">
                            <label for="lista-missao"><strong>Missão:</strong></label>
                            <ul class="list-unstyled" id="lista-missao-devolucao">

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
                                            <th class="text-center col-md-2">Km Chegada</th>
                                        </tr>
                                    </thead>
                                    <tbody id="lista-devolucao-veiculo"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--gold">Devolução</button>
                </form>
            </div>
        </div>
    </div>
</div>