<div class="modal fade cmg-modal" id="locacaoEntradaSaidaModal" tabindex="-1" role="dialog" aria-labelledby="locacaoEntradaSaidaTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locacaoEntradaSaidaTitle">
                    <span class="cmg-modal__icon"><i class="fas fa-calendar-alt"></i></span>
                    <span>
                        Alterar dados da locação
                        <small class="cmg-modal__subtitle">Datas e horários de abertura e fechamento</small>
                    </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

            <form id="form-editar-dados-locacao">
                <input type="hidden" id="id_locacao_entrada_edit" name="id_locacao_entrada">
                <input type="hidden" id="id_locacao_saida_edit" name="id_locacao_saida">

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="cmg-section">
                            <h6 class="cmg-section__title"><i class="fas fa-sign-in-alt"></i> Abertura</h6>
                            <div class="cmg-field">
                                <label class="cmg-field__label" for="dataAberturaLocacao">Data</label>
                                <input type="date" class="form-control" id="dataAberturaLocacao" name="data_in">
                            </div>
                            <div class="cmg-field">
                                <label class="cmg-field__label" for="horaAberturaLocacao">Horário</label>
                                <input type="time" class="form-control" id="horaAberturaLocacao" name="hora_in">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="cmg-section">
                            <h6 class="cmg-section__title"><i class="fas fa-sign-out-alt"></i> Fechamento</h6>
                            <div class="cmg-field">
                                <label class="cmg-field__label" for="dataFechamentoLocacao">Data</label>
                                <input type="date" class="form-control" id="dataFechamentoLocacao" name="data_out">
                            </div>
                            <div class="cmg-field">
                                <label class="cmg-field__label" for="horaFechamentoLocacao">Horário</label>
                                <input type="time" class="form-control" id="horaFechamentoLocacao" name="hora_out">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn cmg-btn cmg-btn--ghost" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn cmg-btn cmg-btn--gold"><i class="fas fa-save"></i> Salvar alterações</button>
                </form>
            </div>
        </div>
    </div>
</div>
