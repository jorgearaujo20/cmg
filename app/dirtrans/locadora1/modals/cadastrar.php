<div class="modal fade" id="cadastrarModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarTitle">Cadastrar Nova Locadora</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-cadastro">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="cadNomeLocadora">Nome Locadora:</label>
                                    <input type="text" class="form-control" id="cadNomeLocadora" name="nome">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadNumeroContrato">Número Contrato:</label>
                                    <input type="text" class="form-control" id="cadNumeroContrato" name="numero_contrato">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="cadTipoLocacao">Tipo Locação:</label>
                                    <select class="form-control" name="tipo_locacao">
                                        <option value="">SELECIONE</option>
                                        <option value="1">FIXO</option>
                                        <option value="2">EVENTUAL</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div id="adicionar_intervalo" class="d-none">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-row">
                                    <div class="form-group col-md-3">
                                        <input type="text" class="form-control" name="de[]" placeholder="De">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input type="text" class="form-control" name="ate[]" placeholder="Até">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <input type="text" class="form-control" name="valor[]" placeholder="Valor dos dias">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <button class="btn btn-success add_intervalo" data-toggle="tooltip" data-placement="top" title="Adicionar mais Intervalos."><i class="fas fa-plus"></i></button>
                                    </div>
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