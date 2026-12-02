<div class="modal fade cmg-modal" id="addEfetvioMissaoModal" tabindex="-1" role="dialog" aria-labelledby="addEfetvioMissaoTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEfetvioMissaoTitle">Adicionar Efetivo Missão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:10px;">

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-row">
                            <div class="form-group col-md-5">
                                <label for="cadEfetivoMissao">Efetivo:</label>
                                <select class="form-control" id="cadEfetivoMissao" name="efetivo">

                                </select>
                                <input type="hidden" id="cadIdMissao">
                            </div>
                            <div class="form-group col-md-7">
                                <label for="cadEscolhidoMissao">Escolhidos:</label>
                                <ul class="unstyle" id="cadEscolhidoMissao">

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-finalizar-escolha-efetivo">Finalizar</button>
            </div>
        </div>
    </div>
</div>