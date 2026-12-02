<div class="modal fade cmg-modal" id="visualizarDetalhesMissaoModal" tabindex="-1" role="dialog" aria-labelledby="visualizarDetalhesMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="visualizarDetalhesMissaoTitle">Visualização Detalhes Missão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="hidden" id="visualIdMissao">
                    
                    <div class="col-xs-12 col-sm-12 col-md-4">
                        <ul class="list-unstyled" id="lista-detalhe-missao">

                        </ul>
                        <div class="d-flex flex-row mb-3" id="btn-funcoes-gerais">

                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-8">
                        <ul id="lista-detalhe-efetivo">

                        </ul>
                        <div class="d-flex flex-row mb-3" id="btn-adicionar-efetivo">

                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <label class="text-danger">VEÍCULO ATRELADOS:</label>
                        <ul class="list-unstyled" id="lista-detalhe-veiculo">

                        </ul>
                    </div>

                </div>
            </div>
            <div class="modal-footer bg-whitesmoke br d-flex justify-content-between">
                <button type="button" class="btn btn-info" id="btn-atrelar-veiculo-missao">Atrelar Veículo</button>
                <div id="btn-autorizar-missao-distrans"></div>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>