<div class="modal fade" id="locacaoEntradaSaidaModal" tabindex="-1" role="dialog" aria-labelledby="locacaoEntradaSaidaTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locacaoEntradaSaidaTitle">Alterando Dados de Locação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

            <form id="form-editar-dados-locacao">
                <div class="row">
                <input type="hidden" id="id_locacao_entrada_edit" name="id_locacao_entrada">
                <input type="hidden" id="id_locacao_saida_edit" name="id_locacao_saida">
                    <div class="col-xs-12 col-sm-6 col-md-6">                        
                            <div class="card">
                                <div class="card-header">Dados Locação Abertura</div>
                                <div class="card-body">
                                    <div class="form-group col-md-12">
                                        <label for="dataAberturaLocacao">data:</label>
                                        <input type="date" class="form-control" id="dataAberturaLocacao" name="data_in">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="horaAberturaLocacao">Horário:</label>
                                        <input type="time" class="form-control" id="horaAberturaLocacao" name="hora_in">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-md-6">                        
                            <div class="card">
                                <div class="card-header">Dados Locação Fechamento</div>
                                <div class="card-body">
                                    <div class="form-group col-md-12">
                                        <label for="dataFechamentoLocacao">data:</label>
                                        <input type="date" class="form-control" id="dataFechamentoLocacao" name="data_out">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="horaFechamentoLocacao">Horário:</label>
                                        <input type="time" class="form-control" id="horaFechamentoLocacao" name="hora_out">
                                    </div>
                                </div>
                            </div>
                    </div>

                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Alterar</button>
                </form>
            </div>
        </div>
    </div>
</div>