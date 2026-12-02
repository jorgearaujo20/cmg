<div class="modal fade cmg-modal" id="cadMissaoDistransMissaoModal" tabindex="-1" role="dialog" aria-labelledby="cadMissaoDistransMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadMissaoDistransMissaoTitle">Nova Missão Distrans</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-cad-missao-distrans">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cadCidadeMissao">Cidade:</label>
                                    <select class="form-control" id="cadCidadeMissao" name="cidade">
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cadNomeMissao">Nome Missão:</label>
                                    <input type="text" class="form-control" id="cadNomeMissao" name="nome_missao">
                                    <input type="hidden" id="cadIdMissao">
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