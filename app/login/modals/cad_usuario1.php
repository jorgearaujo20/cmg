<div class="modal fade" id="cadastrarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarEfetivoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarEfetivoTitle">Cadastrar Usuário</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="form-cad-usuario">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputCode">Matrícula</label><br>
                                <em class="text-danger" style="font-size:10px;">digite sua matrícula sem ponto e sem dígito</em>
                                <input type="text" class="form-control" id="inputCode" name="code" placeholder="Matrícula do Policial" maxlength="8"  required>
                            </div>
                            <div class="form-group col-md-8">
                                <label for="inputNome">Nome</label>
                                <em class="text-danger" style="font-size:10px;">digite nome completo</em>
                                <input type="text" class="form-control" id="inputNome" name="nome" placeholder="Digite seu nome completo" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputSit">Situação</label>
                                <select  class="form-control" name="situacao" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputInst">Instituição</label>
                                <select class="form-control" name="instituicao" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputPost">Posto/Graduação</label>
                                <select class="form-control" name="posto_grad" required>

                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputPassword">Diretoria</label>
                                <select class="form-control" name="diretoria" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputPassword">Escolha uma Senha</label>
                                <input type="password" class="form-control" id="inputPassword" name="senha" required>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Cadastrar</button>
            </div>
            </form>
        </div>
    </div>
</div>