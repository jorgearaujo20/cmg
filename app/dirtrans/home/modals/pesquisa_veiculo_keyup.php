<div class="modal fade cmg-modal" id="pesquisaVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="pesquisaVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesquisaVeiculoTitle">Buscar Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <input type="hidden" id="id_lista_os_modal_pesquisa_veiculo">
                            <input type="hidden" id="id_os_modal_pesquisa_veiculo">
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="pesquisarVeiculoModal">Veículo:</label>
                                    <input type="text" class="form-control" id="pesquisarVeiculoModal" placeholder="Pesquise Placa ou Modelo">
                                    <input type="hidden" id="id_pesquisa_veiculo_modal">
                                    <div class="list-group" id="lista-pesquisa-veiculo-modal">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-success" id="btn-inserir-veiculo-modal">Inserir</button>
            </div>
        </div>
    </div>
</div>