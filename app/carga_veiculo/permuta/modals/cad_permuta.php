<div class="modal fade" id="cadPermutaModal" tabindex="-1" role="dialog" aria-labelledby="cadPermutaTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPermutaTitle">Ficha de Permuta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="font-size:11px;">

                <div class="row">
            <form id="form-cad-permuta">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="cadDataEscalado">Data Escalado:</label>
                                <input type="date" class="form-control" id="cadDataEscalado" name="data_escalado" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="cadDataPermuta">Data Permuta:</label>
                                <input type="date" class="form-control" id="cadDataPermuta" name="data_permuta" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="cadPermutante">Permutante:</label>
                                <select class="form-control" id="cadPermutante" name="permutante" required>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="cadMotivo">Motivo:</label>
                                <input type="text" class="form-control" id="cadMotivo" name="motivo" required>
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
                <button type="submit" class="btn btn-success">Solicitar</button>
                </form>
            </div>
        </div>
    </div>
</div>