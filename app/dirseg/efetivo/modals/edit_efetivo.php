<div class="modal fade" id="editarEfetivoModal" tabindex="-1" role="dialog" aria-labelledby="editarEfetivoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarEfetivoTitle">Efetivo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-efetivo">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputCode">Matrícula</label>
                                <input type="number" class="form-control" id="inputCode-edit" name="code" placeholder="Matrícula do Policial">
                                <input type="hidden" id="inputId-edit" name="id">
                            </div>
                            <div class="form-group col-md-8">
                                <label for="inputNome">Nome</label>
                                <input type="text" class="form-control" id="inputNome-edit" name="nome" placeholder="Nome do Policial">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputSit-edit">Situação</label>
                                <select id="inputSit-edit" class="form-control inputSit" name="situacao">

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputInst-edit">Instituição</label>
                                <select id="inputInst-edit" class="form-control inputInst" name="instituicao">

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputPost-edit">Posto/Graduação</label>
                                <select id="inputPost-edit" class="form-control inputPost" name="posto_grad">

                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputPassword">Diretoria</label>
                                <select id="inputDiretoria-edit" class="form-control inputDiretoria" name="diretoria" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputTipo-edit">Tipo</label>
                                <select id="inputTipo-edit" class="form-control inputTipo" name="tipo" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4 selectNivel">
                                <label for="inputNivel-edit">Nível</label>
                                <select id="inputNivel-edit" class="form-control inputNivel" name="nivel" required>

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