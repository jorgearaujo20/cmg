<div class="modal fade" id="resolverOsOficinaFrotaMissaoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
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
                                <!-- Formulário de Avaliação -->
                                <div class="col-xs-12 col-sm-12 col-md-12"><!-- Incício -->
                                    <form id="form-cad-frota-avaliacao">
                                        <input type="hidden" name="id_os_oficina" id="id_os_avaliacao_frota">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_avaliacao_frota">
                                        
                                                <h6 class="text-center text-danger">AVALIAÇÃO TÉCNICA DA OFICINA</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-8">
                                                                <label for="cadNomeAvaliacaoFrotaOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeAvaliacaoFrotaOs" name="nome_avaliacao">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="cadDataAvaliacaoFrotaOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataAvaliacaoFrotaOs" name="data_avaliacao">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioEncaminharFrota" name="encaminhamento_frota" class="custom-control-input" value="ENCAMINHAR">
                                                                <label class="custom-control-label" for="cadRadioEncaminharFrota">Encaminhar Oficina Contratada</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioConsertFrota" name="encaminhamento_frota" class="custom-control-input" value="CONSERTO">
                                                                <label class="custom-control-label" for="cadRadioConsertFrota">Conserto na Oficina da DT</label>
                                                            </div>
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input type="radio" id="cadRadioAmbosFrota" name="encaminhamento_frota" class="custom-control-input" value="AMBOS">
                                                                <label class="custom-control-label" for="cadRadioAmbosFrota">Ambos</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoAvaliacaoFrota">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoAvaliacaoFrota" name="descricao_avaliacao" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-row-reverse">
                                                    <button type="submit" class="btn" id="btn-os-frota-avaliacao"></button>
                                                </div>
                                    </form>
                                </div>
                                <!-- Fim Avaliação -->
                                <!-- Formulário de Controle -->
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <form id="form-cad-frota-controle">
                                        <input type="hidden" name="id_os_oficina" id="id_os_controle_frota">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_controle_frota">
                                        
                                                <h6 class="text-center text-danger">CONTROLE DO ALMOXARIFADO</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                                <label for="cadNomeControleAlmoOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeControleAlmoOs" name="nome_controle">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadSmvControleAlmoOs">SMV:</label>
                                                                <input type="text" class="form-control" id="cadSmvControleAlmoOs" name="smv_controle">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadDataControleAlmoOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataControleAlmoOs" name="data_controle">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoAlmoOs">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoAlmoOs" name="descricao_almo" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-row-reverse">
                                                        <button type="submit" class="btn" id="btn-os-frota-controle"></button>
                                                    </div>
                                                </div>
                                    </form>
                                </div>
                                <!-- Fim Controle -->
                                <!-- Formulário de Conclusão -->
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <form id="form-cad-frota-conclusao">
                                        <input type="hidden" name="id_os_oficina" id="id_os_conclusao_frota">
                                        <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_conclusao_frota">
                                        
                                                <h6 class="text-center text-danger">CONCLUSÃO DO SERVIÇO DE MANUTENÇÃO</h6>
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                                <label for="cadNomeFrotaConclusaoOs">Nome:</label>
                                                                <select class="form-control selectNomeOs" id="cadNomeFrotaConclusaoOs" name="nome_conclusao">
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadFicalPcConclusaoOs">N. Fiscal Pç:</label>
                                                                <input type="text" class="form-control" id="cadFicalPcConclusaoOs" name="fiscal_pc_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadDataFrotaConclusaoOs">Data:</label>
                                                                <input type="date" class="form-control" id="cadDataFrotaConclusaoOs" name="data_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="cadValorFrotaConclusaoOs">Valor:</label>
                                                                <input type="text" class="form-control" id="cadValorFrotaConclusaoOs" name="valor_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadFicalSvConclusaoOs">N. Fiscal Sv:</label>
                                                                <input type="text" class="form-control" id="cadFicalSvConclusaoOs" name="fiscal_sv_conclusao">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="cadKmFrotaConclusaoOs">Km:</label>
                                                                <input type="text" class="form-control" id="cadKmFrotaConclusaoOs" name="km_conclusao">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <!--  -->
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                                <label for="cadDescricaoFrotaConclusaoOs">Descrição:</label>
                                                                <textarea class="form-control" id="cadDescricaoFrotaConclusaoOs" name="descricao_conclusao" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-row-reverse">
                                                        <button type="submit" class="btn" id="btn-os-frota-conclusao"></button>
                                                    </div>

                                                </div>
                                    </form>
                                </div>
                                <!-- Fim Conclusão -->
                            </div><!-- card-body -->
                        </div><!-- card -->
                    </div><!-- col -->
                </div><!-- Row -->

            </div><!-- modal-body -->
            <div class="modal-footer bg-whitesmoke">
                <form id="form-frota-finalizar-os">
                    <input type="hidden" name="id_os_oficina" id="id_os_finalizar_frota">
                    <input type="hidden" name="id_tipo_servico" id="id_tipo_servico_finalizar_frota">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="btn-finalizar-os-frota">FINALIZAR O.S</button>
                </form>
            </div>
        </div>
    </div>
</div>