<div class="modal fade" id="visualizarOsOficinaMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizarOsOficinaMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarOsOficinaMissaoTitle"></h5>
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
                                                <input type="number" class="form-control visualNumeroOsOf" disabled>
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
                                            <div class="input-group mb-2 situacao-preenchida-situacao-os">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <table class="table table-bordered lista-preenchida-sinistro-veiculo-os">
                                        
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
                                            <tbody class="lista-preenchida-chefe-operacoes-os"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputEditNumeroOs1" class="col-sm-3 col-form-label">Observação:</label>
                                        <div class="col-sm-9">
                                            <div class="form-group">
                                                <div class="input-group mb-2">
                                                    <textarea class="form-control observacao-preenchida-os" rows="3" disabled></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12"><!-- Incício -->
                                        <h6 class="text-center text-danger">AVALIAÇÃO TÉCNICA DA OFICINA</h6>
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-8 col-md-8">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-7">
                                                        <label for="visualNomeOs">Nome:</label>
                                                        <input type="text" class="form-control" id="visualNomeOs" name="nome">
                                                    </div>
                                                    <div class="form-group col-md-5">
                                                        <label for="visualDataOs">Data:</label>
                                                        <input type="date" class="form-control" id="visualDataOs" name="data">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="visualRadioEncaminharLocadora" name="encaminhamento" class="custom-control-input" value="ENCAMINHAR OFICINA CONTRATADA">
                                                        <label class="custom-control-label" for="visualRadioEncaminharLocadora">Encaminhar Oficina Contratada</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="visualRadioConsertoDt" name="encaminhamento" class="custom-control-input" value="CONSERTO OFICINA DT">
                                                        <label class="custom-control-label" for="visualRadioConsertoDt">Conserto na Oficina da DT</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" id="visualRadioAmbos" name="encaminhamento" class="custom-control-input" value="AMBOS">
                                                        <label class="custom-control-label" for="visualRadioAmbos">Ambos</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="visualDescricaoOs">Descrição:</label>
                                                        <textarea class="form-control" id="visualDescricaoOs" name="descricao" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <h6 class="text-center text-danger">CONTROLE DO ALMOXARIFADO</h6>
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label for="visualNomeControleOs">Nome:</label>
                                                        <input type="text" class="form-control" id="visualNomeControleOs" name="nome_controle">
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label for="visualSmvOs">SMV:</label>
                                                        <input type="text" class="form-control" id="visualSmvOs" name="smv">
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label for="visualDataControleOs">Data:</label>
                                                        <input type="date" class="form-control" id="visualDataControleOs" name="data_controle">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="visualPecasOs">Peças:</label>
                                                        <textarea class="form-control" id="visualPecasOs" name="pecas" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- fim -->
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <h6 class="text-center text-danger">CONCLUSÃO DO SERVIÇO DA OFICINA</h6>
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label for="visualNomeConclusaoOs">Nome:</label>
                                                        <select class="form-control selectNomeOs" id="visualNomeConclusaoOs" name="nome_conclusao">
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label for="visualDataConclusaoOs">Data:</label>
                                                        <input type="date" class="form-control" id="visualDataConclusaoOs" name="data_conclusao">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="visualRadioConclusao" name="conclusao" class="custom-control-input" value="CONCLUIDO">
                                                            <label class="custom-control-label" for="visualRadioConclusao">Serviço Concluído</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="visualRadioPendente" name="conclusao" class="custom-control-input" value="PENDENTE">
                                                            <label class="custom-control-label" for="visualRadioPendente">Serviço Pendente</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <!--  -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="visualObsConclusaoOs">Descrição:</label>
                                                        <textarea class="form-control" id="visualObsConclusaoOs" name="observacao_conclusao" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- fim -->
                                <div class="d-flex flex-row-reverse" id="btn-imprimir">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke">
                <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button> -->
            </div>
        </div>
    </div>
</div>