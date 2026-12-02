<div class="modal fade" id="cadastrarPecaModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarPecaTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarPecaTitle">CADASTRAR PEÇA</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-peca">
                    <div class="form-row">
                        <div class="form-group col-md-9">
                            <label for="cadNomePeca">Nome da Peça:</label>
                            <input type="text" class="form-control" id="cadNomePeca" name="nome" placeholder="Digite o nome da peça" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="cadQunatidadePeca">Quantidade:</label>
                            <input type="number" class="form-control" name="quantidade" id="cadQunatidadePeca" required>
                        </div>
                        <div class="form-group col-md-9">
                            <label for="cadVeiculoPeca">Veículo Empregado:</label>
                            <input type="text" class="form-control" id="cadVeiculoPeca" name="veiculo" placeholder="Digite o veiculo da peça" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
            </div>
            </form>
        </div>
    </div>
</div>