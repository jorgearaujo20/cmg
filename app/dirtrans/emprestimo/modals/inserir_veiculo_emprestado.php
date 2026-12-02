<div class="modal fade" id="inserirVeiculoEMprestadoModal" tabindex="-1" role="dialog" aria-labelledby="inserirVeiculoEMprestadoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inserirVeiculoEMprestadoTitle">Inserir Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <form id="form-inserir-veiculo-emprestimo">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label for="cadVeiculoEmprestimo">Veículo:</label>
                                            <input type="text" class="form-control" id="cadVeiculoEmprestimo">
                                            <input type="hidden" id="IdCadVeiculoEmprestimo" name="id_veiculo">
                                            <input type="hidden" id="id_local_Emprestimo" name="id">
                                            <ul class="list-group" id="lista-veiculo-emprestimo"></ul>
                                        </div>
                                    </div>
                                </div>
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