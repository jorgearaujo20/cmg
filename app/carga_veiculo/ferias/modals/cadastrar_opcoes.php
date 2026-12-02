<div class="modal fade" id="cadOpcaoPlanoFeriasMissaoModal" tabindex="-1" role="dialog" aria-labelledby="cadOpcaoPlanoFeriasMissaoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadOpcaoPlanoFeriasMissaoMissaoTitle">Cadastrar Plano de Férias</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">
                <form id="form-cad-opcao-plano-ferias">

                    <div class="row">
                        <div class="col-12">
                            <legend class="text-danger">
                                <h6>1º OPÇÃO</h6>
                            </legend>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label class="d-block">Quantidades de Dias:</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="qtn_dias" id="inlineradio1" value="10">
                                        <label class="form-check-label" for="inlineradio1">10+10+10 dias</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="qtn_dias" id="inlineradio2" value="15">
                                        <label class="form-check-label" for="inlineradio2">15+15 dias</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="qtn_dias" id="inlineradio3" value="30">
                                        <label class="form-check-label" for="inlineradio3">30 dias</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row d-none" id="periodo-10-plano-ferias">
                                <div class="form-group col-4">
                                    <label>Data 1:</label>
                                    <input type="date" class="form-control" name="data10_1">
                                </div>
                                <div class="form-group col-4">
                                    <label>Data 2:</label>
                                    <input type="date" class="form-control" name="data10_2">
                                </div>
                                <div class="form-group col-4">
                                    <label>Data 3:</label>
                                    <input type="date" class="form-control" name="data10_3">
                                </div>
                            </div>
                            <div class="form-row d-none" id="periodo-15-plano-ferias">
                                <div class="form-group col-6">
                                    <label>Data 1:</label>
                                    <input type="date" class="form-control" name="data15_1">
                                </div>
                                <div class="form-group col-6">
                                    <label>Data 2:</label>
                                    <input type="date" class="form-control" name="data15_2">
                                </div>
                            </div>
                            <div class="form-row d-none" id="periodo-30-plano-ferias">
                                <div class="form-group col-12">
                                    <label>Data:</label>
                                    <input type="date" class="form-control" name="data30">
                                </div>
                            </div>                            
                        </div> <!-- col -->
                    </div><!-- row -->

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</div>