<div class="modal fade" id="cadastrarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarUsuarioTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarUsuarioTitle">Cadastrar Novo Usuário</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-cadastro-usuario">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="cadMatriculaUsuario">Matrícula:</label>
                                    <input type="text" class="form-control" id="cadMatriculaUsuario" name="code">
                                </div>
                                <div class="form-group col-md-8">
                                    <label for="cadNomeUsuario">Nome:</label>
                                    <input type="text" class="form-control" id="cadNomeUsuario" name="nome">
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="cadIntituicaoUsuario">Instituição:</label>
                                    <select class="form-control" name="instituicao" id="cadIntituicaoUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="cadPostoGradUsuario">Posto/Graduação:</label>
                                    <select class="form-control" name="posto_grad" id="cadPostoGradUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="cadDiretoriaUsuario">Diretoria:</label>
                                    <input type="text" class="form-control" id="cadDiretoriaUsuario" value="TRANSPORTE" disabled>
                                    <input type="hidden" name="diretoria" value="4">
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="cadTelaUsuario">Tela Acesso:</label>
                                    <select class="form-control" name="tela" id="cadTelaUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="cadTipoAcessoUsuario">Tipo Acesso:</label>
                                    <select class="form-control" name="tipo_acesso" id="cadTipoAcessoUsuario">
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="cadNivelAcessoUsuario">Nível Acesso:</label>
                                    <select class="form-control" name="nivel_acesso" id="cadNivelAcessoUsuario">
                                    </select>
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