<div class="modal fade" id="pesquisaVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="pesquisaVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesquisaVeiculoTitle">Veículos Emprestados</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">
                
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Pesquisar:</label>
                                    <input type="text" class="form-control" id="pesquisa-veiculo-emprestimo">
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <th>Veículo</th>
                                    <th>Local</th>
                                </thead>
                                <tbody id="lista-veiculo-emprestado"></tbody>
                            </table>
                        </div>
                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>                
            </div>
        </div>
    </div>
</div>