<div class="modal fade" id="editarPecaModal" tabindex="-1" role="dialog" aria-labelledby="editarPecaTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarPecaTitle">EDITAR PEÇA</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-peca">
                    <div class="form-row">
                        <div class="form-group col-md-9">
                            <label for="editNomePeca">Nome da Peça:</label>
                            <input type="text" class="form-control" id="editNomePeca" name="nome" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="editQunatidadePeca">Quantidade:</label>
                            <input type="number" class="form-control" name="quantidade" id="editQunatidadePeca" required>
                        </div>
                        <div class="form-group col-md-9">
                            <label for="editVeiculoPeca">Veículo Empregado:</label>
                            <input type="text" class="form-control" id="editVeiculoPeca" name="veiculo" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
            </div>
            </form>
        </div>
    </div>
</div>