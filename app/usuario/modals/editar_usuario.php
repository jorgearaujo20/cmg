<div class="modal fade" id="editarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="editarUsuarioTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarUsuarioTitle">Editar Usuário</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-editar-usuario">
                  <input type="hidden" id="editIdUsuario" name="id">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="editMatriculaUsuario">Matrícula:</label>
                                    <input type="text" class="form-control" id="editMatriculaUsuario" name="code">
                                </div>
                                <div class="form-group col-md-8">
                                    <label for="editNomeUsuario">Nome:</label>
                                    <input type="text" class="form-control" id="editNomeUsuario" name="nome">
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="editIntituicaoUsuario">Instituição:</label>
                                    <select class="form-control" name="instituicao" id="editIntituicaoUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editPostoGradUsuario">Posto/Graduação:</label>
                                    <select class="form-control" name="posto_grad" id="editPostoGradUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editDiretoriaUsuario">Diretoria:</label>
                                    <select class="form-control" name="diretoria" id="editDiretoriaUsuario">
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="editCpfUsuario">CPF:</label>
                                    <input type="text" class="form-control" name="cpf" id="editCpfUsuario" maxlength="11" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editCnhUsuario">CNH:</label>
                                    <input type="text" class="form-control" name="cnh" id="editCnhUsuario" maxlength="11" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editCategoriaUsuario">Categoria:</label>
                                    <select class="form-control" id="editCategoriaUsuario" name="categoria" required>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="AB">AB</option>
                                        <option value="AC">AC</option>
                                        <option value="AD">AD</option>
                                        <option value="AE">AE</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="editValidadeUsuario">Validade CNH:</label>
                                    <input type="date" class="form-control" name="validade" id="editValidadeUsuario" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editTelefoneUsuario">Telefone:</label>
                                    <input type="tel" class="form-control" name="telefone" id="editTelefoneUsuario" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="editTelaUsuario">Tela Acesso:</label>
                                    <select class="form-control" name="tela" id="editTelaUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editTipoAcessoUsuario">Tipo Acesso:</label>
                                    <select class="form-control" name="tipo_acesso" id="editTipoAcessoUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="editNivelAcessoUsuario">Nível Acesso:</label>
                                    <select class="form-control" name="nivel_acesso" id="editNivelAcessoUsuario">
                                    </select>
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