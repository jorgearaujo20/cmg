<div class="modal fade cmg-modal" id="autorizacaoVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="autorizacaoVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="autorizacaoVeiculoMissaoTitle">Lista de Autorização de Veículos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-autorizacao-veiculo-escolhido">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <label>Missão:</label>
                            <strong><span class="text-danger nome-missao"></span></strong>
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Placa</th>
                                        <th>Modelo</th>
                                        <th>Patrimônio</th>
                                        <th>Tipo Patrimônio</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-autorizacao-veiculo"></tbody>
                            </table>
                        </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                    <div id="btn-ordem-servico"></div>
                    <button type="submit" class="btn btn-success" id="btn-autoriza-veiculo">Autorizar</button>
                    <div id="impressao-ordem-servico"></div>
                </form>
            </div>
        </div>
    </div>
</div>