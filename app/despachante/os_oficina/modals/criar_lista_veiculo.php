<div class="modal fade" id="criarOsOficinaRevisaoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="criarOsOficinaRevisaoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="criarOsOficinaRevisaoMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">
                <form id="form-cad-lista-revisao">
                    <div class="row">                        
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="alert alert-warning text-lefy" role="alert">
                                        Para criar O.S da OFICINA, faça a devolução do veículo e se for caso de revisão de viagem, basta pesquisa a placa do veículo e adicionar.
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Veículo:</label>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <div class="input-group mb-2">
                                                    <input type="text" id="pesquisar-veiculo-os-oficina-revisao" class="form-control" placeholder="pesquisar placa,modelo">
                                                    <ul class="list-group" id="lista-escolha-veiculo-os-ofinica-revisao"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th colspan="2" class="text-center">Veículo</th>
                                                    <th rowspan="2" class="text-center">Situação</th>
                                                    <th rowspan="2" class="text-center">Entregue</th>
                                                    <th rowspan="2" class="text-center">Ação</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center">Placa</th>
                                                    <th class="text-center">Modelo</th>
                                                </tr>
                                            </thead>
                                            <tbody id="lista-revisao-veiculo-os"></tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="d-flex flex-row-reverse">
                                        <button type="submit" class="btn btn-success">CRIAR LISTA</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-whitesmoke">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button> -->
            </div>
        </div>
    </div>
</div>