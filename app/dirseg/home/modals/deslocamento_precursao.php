<div class="modal fade" id="deslocamentoPrecursaoModal" tabindex="-1" role="dialog" aria-labelledby="cadPrecursaoTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadPrecursaoTitle">Cadastrar Deslocamento da Precursão</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cad-deslocamento-precursao">
                    <input type="hidden" name="id_missao" class="id_missao">
                    <input type="hidden" name="id_cidade" class="id_cidade">
                    <div class="row">
                        <div class="col-sm-12 col-xs-12 col-md-12">
                            <div class="card">
                                <div class="card-header text-danger">
                                    Informações do Deslocamento
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Descreva o Deslocamento:</label>
                                    <em style="font-size: 10px;">Diga de onde saiu para onde vai</em>
                                    <input type="text" class="form-control" id="cadNomeLocalDeslocamento" name="nome_local">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="deslocamento">Modo Deslocamento:</label><br>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="cadAndandoPrecursao" name="modo" class="custom-control-input" value="ANDANDO">
                                        <label class="custom-control-label" for="cadAndandoPrecursao">Andando</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="cadCarroPrecursao" name="modo" class="custom-control-input" value="CARRO">
                                        <label class="custom-control-label" for="cadCarroPrecursao">Carro</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="cadOutroPrecursao" name="modo" class="custom-control-input" value="OUTRO">
                                        <label class="custom-control-label" for="cadOutroPrecursao">Outro</label>
                                        <input type="text" id="inputCadOutroPrecursao" name="modo_outro" class="form-control d-none">
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="data">Data:</label>
                                    <input type="date" class="form-control" id="cadDataDeslocamentoPrecursao" name="data">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="distancia">Distância(metros):</label>
                                    <input type="text" class="form-control" id="cadDistanciaPrecursao" name="distancia">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="tempo">Tempo:</label>
                                    <em style="font-size: 10px;">Descreva o tempo. ex: 1 hora ou 20 min</em>
                                    <input type="text" class="form-control" id="cadTempoPrecursao" name="tempo">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Observações</label>
                                    <textarea class="form-control" rows="3" id="cadObservacaoDeslocamentoPrecursao" name="observacao"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="submit" class="btn btn-success">Continuar</button>
             </form>
             <form id="form-cad-concluir-precursao">
                <input type="hidden" name="id_missao" class="id_missao">
                <button type="submit" class="btn btn-danger">Concluir</button>
             </form>
            </div>            
        </div>
    </div>
</div>