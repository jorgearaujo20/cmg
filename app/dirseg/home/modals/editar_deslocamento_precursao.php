<div class="modal fade" id="editardeslocamentoPrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="editardeslocamentoPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editardeslocamentoPrecursaoTitle">Editar Deslocamento da Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-edit-deslocamento-precursao">
                    <input type="hidden" name="id_precursao" id="id_precursao">
                    <div class="row">
                        <div class="col-sm-12 col-xs-12 col-md-12">
                            <div class="card">
                                <div class="card-header text-danger">
                                    Informações do Deslocamento
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Descreva o Deslocamento:</label>
                                    <em style="font-size: 10px;">Diga de onde saiu para onde vai</em>
                                    <input type="text" class="form-control" id="editNomeLocalDeslocamento" name="nome_local">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="deslocamento">Modo Deslocamento:</label><br>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="editAndandoPrecursao" name="modo" class="custom-control-input" value="ANDANDO">
                                        <label class="custom-control-label" for="editAndandoPrecursao">Andando</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="editCarroPrecursao" name="modo" class="custom-control-input" value="CARRO">
                                        <label class="custom-control-label" for="editCarroPrecursao">Carro</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="editOutroPrecursao" name="modo" class="custom-control-input" value="OUTRO">
                                        <label class="custom-control-label" for="editOutroPrecursao">Outro</label>
                                        <input type="text" id="inputeditOutroPrecursao" name="modo_outro" class="form-control d-none">
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="editDataDeslocamentoPrecursao" name="data">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="distancia">Distância(metros):</label>
                                    <input type="text" class="form-control" id="editDistanciaPrecursao" name="distancia">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="tempo">Tempo:</label>
                                    <em style="font-size: 10px;">Descreva o tempo. ex: 1 hora ou 20 min</em>
                                    <input type="text" class="form-control" id="editTempoPrecursao" name="tempo">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Observações</label>
                                    <textarea class="form-control" rows="3" id="editObservacaoDeslocamentoPrecursao" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-warning">Editar</button>
             </form>
            </div>            
        </div>
    </div>
</div>