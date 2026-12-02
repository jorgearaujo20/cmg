<div class="modal fade" id="sinistroVeiculoMissaoModal" tabindex="-1" role="dialog" aria-labelledby="sinistroVeiculoMissaoTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="sinistroVeiculoMissaoTitle">Sinistro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:10px;">

                <form id="form-sinistro-veiculo">
                    <div class="row">

                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="cadSinistroVeiculo">Descreva o Sinistro:</label>
                                    <input type="text" class="form-control" id="cadSinistroVeiculo" name="sinistro">
                                    <input type="hidden" id="id_veiculo_modal_sinistro" name="id_veiculo">
                                </div>
                            </div>
                        </div>

                    </div>

            </div>
            <div class="modal-footer bg-whitesmoke br bg-info">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</div>