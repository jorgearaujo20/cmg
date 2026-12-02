<div class="modal fade" id="cadFichaLocacaoVeiculoModal" tabindex="-1" role="dialog" aria-labelledby="cadFichaLocacaoVeiculoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadFichaLocacaoVeiculoTitle">Cadastrar Ficha Locadora</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">
                <form id="form-cadastrar-ficha-locacao">
                    <input type="hidden" id="cad_ficha_id_veiculo" name="id_veiculo">
                    <input type="hidden" id="cad_ficha_id_os" name="id_os">
                    <input type="hidden" id="tipo_solicitacao" name="tipo_solicitacao">
                    <input type="hidden" id="id_list_mv" name="id_list_mv">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="cadFichaLocadoraLocacaoVeiculo">Locadora:</label>
                                    <input type="text" class="form-control" id="cadFichaLocadoraLocacaoVeiculo" name="locadora">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="cadFichaDataLocacaoVeiculo">data:</label>
                                    <input type="date" class="form-control" id="cadFichaDataLocacaoVeiculo" name="data">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="cadFichaHoraLocacaoVeiculo">Horário:</label>
                                    <input type="time" class="form-control" id="cadFichaHoraLocacaoVeiculo" name="horario">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="cadFichaKmInicialLocacaoVeiculo">Km Incial:</label>
                                    <input type="text" class="form-control" id="cadFichaKmInicialLocacaoVeiculo" name="km">
                                </div>
                                <div class="form-group col-md-8">
                                    <label class="d-block">Nível Combustível:</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="combustivelCheio" name="combustivel" value="Cheio">
                                        <label class="form-check-label" for="combustivelCheio">Cheio</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="combustivel3/4" name="combustivel" value="3/4">
                                        <label class="form-check-label" for="combustivel3/4">3/4</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="combustivel1/4" name="combustivel" value="1/4">
                                        <label class="form-check-label" for="combustivel1/4">1/4</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="combustivel1/2" name="combustivel" value="1/2">
                                        <label class="form-check-label" for="combustivel1/2">1/2</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="combustivelReserva" name="combustivel" value="Reserva">
                                        <label class="form-check-label" for="combustivelReserva">Reserva</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="devFichaObsLocacaoVeiculo">Observação:</label>
                                    <input type="text" class="form-control" id="devFichaObsLocacaoVeiculo" name="observacao">
                                </div>
                            </div>
                            <div class="form-row" style="font-size:10px;">
                                <div class="form-group col-sm-12 col-md-4">
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Espelho_Externo">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Espelhos Externos</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Espelho_Interno">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Espelhos Internos</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Acendedor">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Acendedor</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Documento">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Documento</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Estepe">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Estepe</span>
                                    </label>
                                </div>
                                <div class="form-group col-sm-12 col-md-4">
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Macaco">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Macaco</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Triangulo">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Triângulo</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Chave_Roda">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Chave Roda</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Condicionado">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Ar Condicionado</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Tapetes">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Tapetes</span>
                                    </label>
                                </div>
                                <div class="form-group col-sm-12 col-md-4">
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Radio">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Rádio</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Antena">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Antena</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Extintor">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Extintor</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Calotas">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Calotas</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Chaparia">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Chaparia</span>
                                    </label>
                                    <label class="custom-switch mt-2">
                                        <input type="checkbox" name="checklist[]" class="custom-switch-input" value="Pintura">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">Pintura</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</div>