<div class="modal fade" id="criarOsOficinaSinistroMissaoModal" tabindex="-1" role="dialog" aria-labelledby="criarOsOficinaSinistroMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="criarOsOficinaSinistroMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">
                <form id="form-cad-os-sinistro">
                    <div class="row">
                        <input type="hidden" name="id_sinistro" id="id_os_sinistro">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <h5 class="text-center">CASA MILITAR DO GOVERNADOR<br>
                                Diretoria de Transporte</h5>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <h6 class="text-center">ORDEM DE SERVIÇO OFICINA</h6>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Número Ordem Serviço:</label>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">OF-</div>
                                                    </div>
                                                    <input type="number" class="form-control" id="numero-os-sinistro" name="numero_os">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">/<?= date('Y') ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- 
                                    <div class="form-group row">
                                        <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Veículo:</label>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <div class="input-group mb-2">
                                                    <input type="text" id="pesquisar-veiculo-os-oficina-sinistro" class="form-control" placeholder="pesquisar placa,modelo">
                                                    <ul class="list-group" id="lista-escolha-veiculo-os-ofinica-sinistro"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="form-group row">
                                        <table class="table table-bordered ">
                                            <thead>
                                                <tr>
                                                    <th colspan="2" class="text-center">Veículo</th>
                                                    <th colspan="2" class="text-center">Condutor</th>
                                                    <th rowspan="2" class="text-center">Sinistro</th>
                                                    <th rowspan="2" class="text-center">Devolução</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center">Placa</th>
                                                    <th class="text-center">Modelo</th>
                                                    <th class="text-center">Grad</th>
                                                    <th class="text-center">Nome</th>
                                                </tr>
                                            </thead>
                                            <tbody id="lista-sinistro-veiculo-os"></tbody>
                                        </table>
                                    </div>
                                    <div class="col-xs-12 col-sm-8 col-md-8">
                                        <div class="form-group row">
                                            <table class="table table-bordered ">
                                                <thead>
                                                    <tr>
                                                        <th colspan="2" class="text-center">Chefe Operações</th>
                                                        <th rowspan="2" class="text-center">Data</th>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-center">Grad</th>
                                                        <th class="text-center">Nome</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="lista-chefe-operacao-os"></tbody>
                                            </table>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Observação:</label>
                                            <div class="col-sm-9">
                                                <div class="form-group">
                                                    <div class="input-group mb-2">
                                                        <textarea name="observacao" class="form-control" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row-reverse">
                                        <button type="submit" class="btn btn-success">CRIAR O.S</button>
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