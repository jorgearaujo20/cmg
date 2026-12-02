<div class="modal fade" id="visualizarOsOficinaMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizarOsOficinaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarOsOficinaMissaoTitle">Ordem Serviço</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <input type="hidden" name="id_sinistro" id="id_sinistro_os_oficina">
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
                                                <input type="number" class="form-control" id="visualNumeroOsOf" disabled>
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">/<?= date('Y') ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Veículo:</label>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <div class="input-group mb-2" id="situacao-preenchida-situacao-os">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <table class="table table-bordered ">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Veículo</th>
                                                <th class="text-center">Motorista</th>
                                                <th class="text-center">Sinistro</th>
                                                <th class="text-center">Data</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lista-preenchida-sinistro-veiculo-os"></tbody>
                                    </table>
                                </div>
                                <div class="col-xs-12 col-sm-8 col-md-8">
                                    <div class="form-group row">
                                        <table class="table table-bordered ">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Chefe Operações</th>
                                                    <th class="text-center">Data</th>
                                                </tr>
                                            </thead>
                                            <tbody id="lista-preenchida-chefe-operacoes-os"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Observação:</label>
                                        <div class="col-sm-9">
                                            <div class="form-group">
                                                <div class="input-group mb-2">
                                                    <textarea id="observacao-preenchida-os" class="form-control" rows="3" disabled></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-row-reverse" id="btn-imprimir-excluir">
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>