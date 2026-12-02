<div class="modal fade" id="editPermutaModal" tabindex="-1" role="dialog" aria-labelledby="editPermutaTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPermutaTitle">Alterar Dados da Permuta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:12px;">

                <div class="row">
                    <form id="form-edit-permuta">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="editDataEscalado">Data Escalado:</label>
                                    <input type="date" class="form-control" id="editDataEscalado" name="data_escalado" required>
                                    <input type="hidden" id="editIdPermuta" name="id">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editDataPermuta">Data Permuta:</label>
                                    <input type="date" class="form-control" id="editDataPermuta" name="data_permuta" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editPermutante">Permutante:</label>
                                    <select class="form-control" id="editPermutante" name="permutante" required>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="editMotivo">Motivo:</label>
                                    <input type="text" class="form-control" id="editMotivo" name="motivo" required>
                                </div>
                                <!-- <div class="form-group col-md-6">
                                <label for="cadTipo">Tipo:</label>
                                <select class="form-control" id="cadTipo" name="tipo">
                                    <option value="">SELECIONE</option>
                                    <option value="1">PERMUTA</option>
                                    <option value="2">ABONO</option>
                                </select>
                            </div> -->
                            </div>
                        </div>

                </div>

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Alterar</button>
            </div>
            </form>
        </div>
    </div>
</div>