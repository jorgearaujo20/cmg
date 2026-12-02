<div class="modal fade" id="editHospedagemModal" tabindex="-1" role="dialog" aria-labelledby="editHospedagemTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editHospedagemTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-hospedagem">
                <input type="hidden" id="inputEditId" name="id">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    HOSPEDAGEM
                                </div>
                                <div class="card-body">
                                    <div class="form-group col-md-8">
                                        <label for="inputEditSelectCidade">Cidade</label>
                                        <select id="inputEditSelectCidade" class="form-control" name="cidade" required>

                                        </select>
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label>Geolocalização</label>
                                        <input type="text" class="form-control geolocalizacao" id="inputEditGeolocalizacao" name="geolocalizacao">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Nome Local</label>
                                        <input type="text" class="form-control" id="inputEditNomeLocal" name="nome_local">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Endereço</label>
                                        <input type="text" class="form-control endereco" id="inputEditEndereco" name="endereco">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Ponto Referência</label>
                                        <input type="text" class="form-control" id="inputEditPontoReferencia" name="ponto_referencia">
                                    </div>                                    
                                    <div class="form-group col-md-12">
                                        <label>Observação</label>
                                        <input type="text" class="form-control" id="inputEditObservacao" name="observacao">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
            </div>
            </form>
        </div>
    </div>
</div>