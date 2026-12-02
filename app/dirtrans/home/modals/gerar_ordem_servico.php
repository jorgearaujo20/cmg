<div class="modal fade cmg-modal" id="gerarOrdemServicoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="gerarOrdemServicoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="gerarOrdemServicoMissaoTitle">Gerar Ordem de Serviço</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-ordem-servico">
                    <div class="row">
                        <input type="hidden" name="id_missao" id="id_missao_os">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadInputNumeroOs">Número O.S:</label>
                                    <input type="text" class="form-control" id="cadInputNumeroOs" name="numero_os">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadInputLocalApresentacao">Local Apresentação:</label>
                                    <input type="text" class="form-control" id="cadInputLocalApresentacao" name="local_apresentacao">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadInputObjetivoMissao">Objetivo Missão:</label>
                                    <textarea type="text" class="form-control" id="cadInputObjetivoMissao" name="objetivo_missao"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadInputDataInicio">Data Início:</label>
                                    <input type="date" class="form-control" id="cadInputDataInicio" name="data_inicio">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadInputHoraInicio">Horário:</label>
                                    <input type="time" class="form-control" id="cadInputHoraInicio" name="hora_inicio">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadInputSolicitante">Solicitante:</label>
                                    <input type="text" class="form-control" id="cadInputSolicitante" name="solicitante">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadInputReferenciaDoc">Referência Documento:</label>
                                    <input type="text" class="form-control" id="cadInputReferenciaDoc" name="referencia_doc">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadInputObservacao">Observação:</label>
                                    <input type="text" class="form-control" id="cadInputObservacao" name="observacao">
                                </div>
                            </div>
                        </div>

                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Gerar</button>
                </form>
            </div>
        </div>
    </div>
</div>