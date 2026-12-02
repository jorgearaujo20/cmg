<div class="modal fade" id="locacaoVeiculoSubstitutoModal" tabindex="-1" role="dialog" aria-labelledby="locacaoVeiculoSubstitutoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locacaoVeiculoSubstitutoTitle">Inserir Veículo Substituto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <form id="form-inserir-veiculo-substituto">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <input type="hidden" id="idLocacaoVeiculo" name="id_locacao">
                            <input type="hidden" id="idVeiculo" name="id_veiculo">
                            <div class="form-group col-md-12">
                                <label for="inputCadSeekVeiculoOs">Veículo Substituto:</label>
                                <input type="text" class="form-control" id="inputCadSeekVeiculoOs" placeholder="pesquisar por placa">
                                <div class="list-group" id="list-veiculo-select">

                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="dataLocacaoVeiculoSubstituto">data:</label>
                                <input type="date" class="form-control" id="dataLocacaoVeiculoSubstituto" name="data">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="horaLocacaoVeiculoSubstituto">Horário:</label>
                                <input type="time" class="form-control" id="horaLocacaoVeiculoSubstituto" name="hora">
                            </div>
                        </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Inserir</button>
                </form>
            </div>
        </div>
    </div>
</div>