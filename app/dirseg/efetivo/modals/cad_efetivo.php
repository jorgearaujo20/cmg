<div class="modal fade" id="cadastrarEfetivoModal" tabindex="-1" role="dialog" aria-labelledby="cadastrarEfetivoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarEfetivoTitle">Efetivo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-efetivo">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputCode">Matrícula</label>
                                <input type="number" class="form-control" id="inputCode" name="code" placeholder="Matrícula do Policial" required>
                            </div>
                            <div class="form-group col-md-8">
                                <label for="inputNome">Nome</label>
                                <input type="text" class="form-control" id="inputNome" name="nome" placeholder="Nome do Policial" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="inputSit">Situação</label>
                                <select id="inputSit" class="form-control inputSit" name="situacao" required>
                                    
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputInst">Instituição</label>
                                <select id="inputInst" class="form-control inputInst" name="instituicao" required>
                                    
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="inputPost">Posto/Graduação</label>
                                <select id="inputPost" class="form-control inputPost" name="posto_grad" required>
                                    
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <!-- <div class="form-group col-md-4">
                                <label for="inputTipo">Tipo</label><a tabindex="0" role="button" 
                                                                      data-toggle="popover" data-trigger="focus" title="Informações"
                                                                      data-content="Tipo: GESTOR para usuário com acesso total,
                                                                      COLABORADOR para usuário auxiliar da DIRSEG ou DIRTRANS,
                                                                      COMUM para usuário quem só vai usar em viagem"><span class="badge badge-danger">?</span></a>
                                <select id="inputTipo" class="form-control inputTipo" name="tipo" required>
                                    
                                </select>
                            </div> -->
                            <div class="form-group col-md-4">
                                <label for="inputPassword">Diretoria</label>
                                <select id="inputDiretoria" class="form-control inputDiretoria" name="diretoria" required>

                                </select>
                            </div>
                            <div class="form-group col-md-4 d-none selectNivel">
                                <label for="inputNivel">Nível</label>
                                <select id="inputNivel" class="form-control inputNivel" name="nivel" required>
                                    
                                </select>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Salvar</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
            </div>
            </form>
        </div>
    </div>
</div>