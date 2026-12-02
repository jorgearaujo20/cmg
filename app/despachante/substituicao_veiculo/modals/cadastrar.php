<div class="modal fade" id="cadastrarVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarVeiculoTitle">Substituição de Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <form id="form-cad-veiculos">
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="">VEÍCULO SUBSTITUÍDO:</label>
                                    <input type="text" class="form-control" id="veiculo-substituido">
                                    <input type="hidden" id="id_veiculo_substituido" name="substituido">
                                    <ul class="list-group" id="lista-veiculo-substituido">
                                        
                                    </ul>
                                </div>
                                <div class="form-group col-12">
                                    <label for="">DATA:</label>
                                    <input type="date" class="form-control" name="data" required>
                                </div>
                                <div class="form-group col-12">
                                    <label for="">VEÍCULO SUBSTITUTO:</label>
                                    <input type="text" class="form-control" id="veiculo-substituto">
                                    <input type="hidden" id="id_veiculo_substituto" name="substituto">
                                    <ul class="list-group" id="lista-veiculo-substituto">
                                        
                                    </ul>
                                </div>
                                <div class="form-group col-12">
                                    <label for="">MOTIVO:</label>
                                    <input type="text" class="form-control" name="motivo" required>
                                </div>
                            </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</div>