<div class="modal fade" id="visualizarVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizarVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarVeiculoMissaoTitle">Detalhes do Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="visualPlacaVeiculo">DETALHES:</label>
                                <ul class="list-unstyled" id="lista-detalhe-veiculo">

                                </ul>
                                <div class="d-flex justify-content-start" id="btn-visual-veiculo"></div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="visualPlacaVeiculo">MISSÕES:</label>
                                <div id="accordion-lista-detalhe">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke">               
               <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>               
            </div>            
        </div>
    </div>
</div>