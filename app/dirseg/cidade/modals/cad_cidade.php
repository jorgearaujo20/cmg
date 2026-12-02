<div class="modal fade" id="cadastrarCidadeModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarCidadeTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarCidadeTitle">Cidade</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-cidade">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputCadCidade">Cidade</label>
                                <input type="text" class="form-control" id="inputCadCidade" name="cidade" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputCadRegiao">Região</label>
                                <select id="inputCadRegiao" class="form-control inputRegiao" name="regiao" required>
                                    
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputCadUnidade">Unidade</label>
                                <select id="inputCadUnidade" class="form-control inputUnidade" name="unidade" required>
                                    
                                </select>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Cadastrar</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
            </form>
        </div>
    </div>
</div>