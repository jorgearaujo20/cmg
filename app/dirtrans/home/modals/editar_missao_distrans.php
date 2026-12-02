<div class="modal fade cmg-modal" id="editarNomeMissaoModal" tabindex="-1" role="dialog" aria-labelledby="editarNomeMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarNomeMissaoTitle">Editar Missão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                <form id="form-editar-missao-distrans">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="editCidadeMissao">Cidade:</label>
                                <select class="form-control" id="editCidadeMissao" name="cidade">
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="editNomeMissao">Nome Missão:</label>
                                <input type="text" class="form-control" id="editNomeMissao" name="nome_missao">
                                <input type="hidden" id="editIdMissao" name="id_missao">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
                </form>
            </div>
        </div>
    </div>
</div>