<div class="modal fade" id="editarCidadeModal" tabindex="-1" role="dialog" aria-labelledby="editarCidadeTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarCidadeTitle">Cidade</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-cidade">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputEditCidade">Cidade</label>
                                <input type="text" class="form-control" id="inputEditCidade" name="cidade">
                                <input type="hidden" id="inputEditId" name="id">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputEditRegiao">Região</label>
                                <select id="inputEditRegiao" class="form-control inputRegiao" name="regiao">
                                    
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputEditUnidade">Unidade</label>
                                <select id="inputEditUnidade" class="form-control inputUnidade" name="unidade">
                                    
                                </select>
                            </div>
                        </div>                       
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-warning">Editar</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
            </form>
        </div>
    </div>
</div>