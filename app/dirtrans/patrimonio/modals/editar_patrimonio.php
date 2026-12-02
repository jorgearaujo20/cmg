<div class="modal fade" id="editarPatrimonioModal" tabindex="-1" role="dialog" aria-labelledby="editarPatrimonioTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarPatrimonioTitle">Alterar Patrimônio Veículo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-editar-patrimonio">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="editNomePatrimonio">Nome:</label>
                                    <input type="text" class="form-control" id="editNomePatrimonio" name="nome">
                                    <input type="hidden" id="editIdPatrimonio" name="id">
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