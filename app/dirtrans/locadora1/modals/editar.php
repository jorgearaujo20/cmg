<div class="modal fade" id="editarModal" tabindex="-1" role="dialog" aria-labelledby="editarTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarTitle">Alterar Dados Locadora</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <form id="form-editar">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="editNomeLocadora">Nome Local:</label>
                                    <input type="text" class="form-control" id="editNomeLocadora" name="nome">
                                    <input type="hidden" id="editLocadoraId" name="id">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="editNumeroContrato">Número Contrato:</label>
                                    <input type="text" class="form-control" id="editNumeroContrato" name="numero_contrato">
                                </div>
                            </div>
                        </div> 
                        <div id="editar_intervalo"></div>                       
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