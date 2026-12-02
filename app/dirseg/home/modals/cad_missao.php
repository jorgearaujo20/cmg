<div class="modal fade" id="cadastrarMissaoModalCenter" tabindex="-1" role="dialog" aria-labelledby="cadastrarMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarMissaoTitle">Missão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card-body" id="primeira-parte">
                    <div class="form-group">
                        <label for="inputMissao">Missão</label>
                        <input type="text" class="form-control" id="inputMissao" placeholder="Nome da Missão">
                        <div id="lista-cidade"></div>
                        <input type="hidden" class="id_missao">
                        <input type="hidden" id="inputIdCidade">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputSuper">Surpevisor</label>
                            <select id="inputSuper" class="form-control" name="supervisor">

                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputCoord">Coordenador</label>
                            <select id="inputCoord" class="form-control" name="coordenador">

                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body d-none" id="segunda-parte">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputEfetivo">Efetivo</label>
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="search" class="form-control" id="pesquisa-efetivo" placeholder="Pesquise o nome">
                                </div>
                            </div>
                            <div id="lista-selecao-efetivo">

                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="inputEfetivo">Lista Efetivo</label>
                            <ul class="list-group" id="lista-cadastrado-missao">
                                
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" id="btn-cancelar" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-avancar">Avançar</button>
                <button type="button" class="btn btn-success d-none" id="btn-finalizar">Finalizar</button>
            </div>
        </div>
    </div>
</div>