<div class="modal fade" id="resolverOsOficinaLocadoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="resolverOsOficinaLocadoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resolverOsOficinaLocadoMissaoTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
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
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group row">
                                        <table class="table table-bordered ">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">O.S Gerada por:</th>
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
                                <!-- Form Avaliação -->

                                <div class="col-xs-12 col-sm-12 col-md-12"><!-- Incício -->
                                    <form id="form-cad-locado-avaliacao-oficina-os">
                                        <input type="hidden" name="id_os_oficina" id="id_os_avaliacao_locado">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_avaliacao_locado">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="text-center text-danger">AVALIAÇÃO TÉCNICA DA OFICINA</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-8">
                                                                <label for="cadNomeAvaliacaoOficinaOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeAvaliacaoOficinaOs" name="nome_avaliacao_oficina">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="cadDataAvaliacaoOficinaOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataAvaliacaoOficinaOs" name="data_avaliacao_oficina">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioEncaminharLocadora" name="encaminhamento_locado" class="custom-control-input" value="ENCAMINHAR">
                                                                <label class="custom-control-label" for="cadRadioEncaminharLocadora">Encaminhar Oficina Contratada</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioConsertoDt" name="encaminhamento_locado" class="custom-control-input" value="CONSERTO">
                                                                <label class="custom-control-label" for="cadRadioConsertoDt">Conserto na Oficina da DT</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAmbos" name="encaminhamento_locado" class="custom-control-input" value="AMBOS">
                                                                <label class="custom-control-label" for="cadRadioAmbos">Ambos</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoAvaliacaoOs">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoAvaliacaoOs" name="descricao_avaliacao" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-row-reverse">
                                                    <button type="submit" class="btn" id="btn-os-locado-avaliacao"></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- Form Controle -->
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <form id="form-cad-locado-controle-os">
                                        <input type="hidden" name="id_os_oficina" id="id_os_controle_locado">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_controle_locado">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="text-center text-danger">CONTROLE ADMINISTRATIVO</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-8">
                                                                <label for="cadNomeControleAdmOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeControleAdmOs" name="nome_controle_adm">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="cadDataControleAdmOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataControleAdmOs" name="data_controle_adm">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="cadRadioConclusaoAdm" name="conclusao_adm" class="custom-control-input" value="EMAIL">
                                                                    <label class="custom-control-label" for="cadRadioConclusaoAdm">Encaminhado E-mail</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="cadRadioOutrosAdm" name="conclusao_adm" class="custom-control-input" value="OUTROS">
                                                                    <label class="custom-control-label" for="cadRadioOutrosAdm">Outros</label>
                                                                </div>
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoAdmOs">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoAdmOs" name="descricao_adm" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-row-reverse">
                                                        <button type="submit" class="btn" id="btn-os-locado-controle"></button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div><!-- fim -->
                                <!-- Form Conclusão -->
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <form id="form-cad-locado-conclusao">
                                        <input type="hidden" name="id_os_oficina" id="id_os_conclusao_locado">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_conclusao_locado">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="text-center text-danger">AVALIAÇÃO DE RETORNO DA CONTRATADA</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                                <label for="cadNomeLocadoConclusaoOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeLocadoConclusaoOs" name="nome_conclusao">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadKmLocadoConclusaoOs">kM:</label>
                                                                <input type="text" class="form-control" id="cadKmLocadoConclusaoOs" name="km_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadDataLocadoConclusaoOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataLocadoConclusaoOs" name="data_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="cadRadioConclusaoRealizado" name="conclusao" class="custom-control-input" value="REALIZADO">
                                                                    <label class="custom-control-label" for="cadRadioConclusaoRealizado">Serviço Realizado</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="cadRadioConclusaoParcial" name="conclusao" class="custom-control-input" value="PARCIALMENTE">
                                                                    <label class="custom-control-label" for="cadRadioConclusaoParcial">Serviço Parcialmente Realizado</label>
                                                                </div>
                                                                <div class="custom-control custom-radio custom-control-inline">
                                                                    <input type="radio" id="cadRadioConclusaoNaoRealizada" name="conclusao" class="custom-control-input" value="NAO REALIAZADO">
                                                                    <label class="custom-control-label" for="cadRadioConclusaoNaoRealizada">Serviço Não Realizado</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoConclusaoOs">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoConclusaoOs" name="descricao_conclusao" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-row-reverse">
                                                        <button type="submit" class="btn" id="btn-os-locado-conclusao">Concluir</button>
                                                    </div>

                                                </div>
                                            </div>
                                    </form>
                                </div>
                                <div class="d-flex flex-row-reverse" id="btn-impressao-os">

                                </div>
                            </div><!-- fim -->

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-whitesmoke">
                <form id="form-locado-finalizar-os">
                    <input type="hidden" name="id_os_oficina" id="id_os_finalizar_locado">
                    <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_finalizar_locado">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="btn-finalizar-os-locados">FINALIZAR O.S</button>
                </form>
            </div>
        </div>
    </div>
</div>