<div class="modal fade" id="visualOsOficinaMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualOsOficinaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualOsOficinaMissaoTitle">Ordem de Serviço Oficina</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:10px;">

                <form id="form-sinistro-veiculo">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <p class="text-center">CASA MILITAR DO GOVERNADOR<br>
                                Dietoria de Transporte</p>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <h5 class="text-center">ORDEM DE SERVIÇO</h5>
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
                                                    <input type="number" class="form-control visualNumeroOsOf" disabled>
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text"><?= date('Y') ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th colspan="2">Veículo</th>
                                                    <th colspan="2">Condutor</th>
                                                    <th rowspan="2">Descrição</th>
                                                    <th rowspan="2">Data</th>
                                                </tr>
                                                <tr>
                                                    <th>Placa</th>
                                                    <th>Modelo</th>
                                                    <th>Grad</th>
                                                    <th>Nome</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="visualRelatoSinistroVeiculo">Relato do Condutor:</label>
                                    <h6 class="text-danger" id="visualRelatoSinistroVeiculo"></h6>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="visualSinistroVeiculo">Chefe Operações:</label>
                                    <div class="form-group col-md-12">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="visualRadioEncaminhamentoOficina" name="encaminhamento" class="custom-control-input" value="OFICINA">
                                            <label class="custom-control-label" for="visualRadioEncaminhamentoOficina">OFICINA</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="visualRadioEncaminhamentoOutro" name="encaminhamento" class="custom-control-input" value="OUTROS">
                                            <label class="custom-control-label" for="visualRadioEncaminhamentoOutro">OUTROS</label>
                                        </div>
                                    </div>
                                    <textarea class="form-control d-none" id="visualSinistroVeiculo" rows="3" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br bg-info">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Criar O.S</button> -->
                </form>
            </div>
        </div>
    </div>
</div>