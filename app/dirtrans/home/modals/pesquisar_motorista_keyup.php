<div class="modal fade cmg-modal" id="pesquisaMotoristaModal" tabindex="-1" role="dialog" aria-labelledby="pesquisaMotoristaTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesquisaMotoristaTitle">Buscar Motorista</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <input type="hidden" id="id_lista_os_modal_pesquisa_motorista">
                            <input type="hidden" id="id_os_modal_pesquisa_motorista">
                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="pesquisarMotoristaModal">Motorista:</label>
                                    <input type="text" class="form-control" id="pesquisarMotoristaModal" placeholder="Pesquise nome ou matrícula">
                                    <input type="hidden" id="id_pesquisa_efetivo_modal">
                                    <div class="list-group" id="lista-pesquisa-motorista-modal">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-success" id="btn-inserir-motorista-modal">Inserir</button>
            </div>
        </div>
    </div>
</div>