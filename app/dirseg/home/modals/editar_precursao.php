<div class="modal fade" id="editarPrecussaoModalCenter" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-editar-precussao">
                    <input type="hidden" id="id_precursao" name="id_precursao">
                    <input type="hidden" id="id_cidade" name="id_cidade">

                    <div class="row">
                        <div class="col-sm-12 col-md-6 d-none" id="mostra-edit-zph-precursao">
                            <div class="form-row">

                                <div class="card-header text-danger">
                                    ZPH
                                </div>
                                <div class="card-body">
                                    <div class="form-group col-sm-12 col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioEstagioPrecursao" value="estadio">
                                            <label class="form-check-label" for="editRadioEstagioPrecursao">Estádio Futebol</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioCampoPrecursao" value="campo futebol">
                                            <label class="form-check-label" for="editRadioCampoPrecursao">Campo Futebol</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioGramadoPrecursao" value="gramado">
                                            <label class="form-check-label" for="editRadioGramadoPrecursao">Terreno Gramado</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioAeroportoPrecursao" value="aeroporto">
                                            <label class="form-check-label" for="editRadioAeroportoPrecursao">Aeroporto</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioAerodromoPrecursao" value="aerodromo">
                                            <label class="form-check-label" for="editRadioAerodromoPrecursao">Aerodromo</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="zph" type="radio" id="editRadioOutrosPrecursao" value="outros">
                                            <label class="form-check-label" for="editRadioOutrosPrecursao">Outros</label>
                                        </div>
                                        <div class="form-group col-md-12 zph_descricao_outros d-none">
                                            <input type="text" class="form-control" id="editInputRadioOutrosPrecursao" name="descricao_outros">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Coordenadas Geográficas</label>
                                            <input type="text" class="form-control" id="editCoordenadasPrecursao" name="coordenadas">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="editRemacarLocalizacao" name="remarcar_localizacao" valor="1">
                                                <label class="form-check-label" for="editRemacarLocalizacao">Remarcar Localização</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Registro do Local(vídeo)</label>
                                            <input type="file" class="form-control" name="video">
                                            <input type="hidden" id="editVideoAntigoPrecursao" name="video_antigo">
                                            <div id="edit-visulizacao-local-precursao"></div>
                                        </div>
                                    </div>
                                    <div class="card-header text-danger">
                                        Operação
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group col-md-12">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="operacao" type="radio" id="editRadioDiurnoPrecursao" value="Diurno">
                                                <label class="form-check-label" for="editRadioDiurnoPrecursao">Diurno</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="operacao" type="radio" id="editRadioDiurnoNortunoPrecursao" value="Diurno-Nortuno">
                                                <label class="form-check-label" for="editRadioDiurnoNortunoPrecursao">Diurno/Noturno</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- Fim col-sm-12 -->

                        <div class="col-sm-12 col-md-6">
                            <div class="form-row">

                                <div class="card-header text-danger">
                                    Informações do Local
                                </div>
                                <div class="card-body">
                                    <div class="form-group col-md-12">
                                        <label for="deslocamento" id="text-edit-deslocamento"></label>
                                        <input type="text" class="form-control" id="editNomeLocalPrecursao" name="nome_local">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="deslocamento">Situação:</label><br>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="editZphPrecursao" name="situacao" class="custom-control-input" value="zph">
                                            <label class="custom-control-label" for="zph">ZPH</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="editModoDeslocamentoPrecursao" name="situacao" class="custom-control-input" value="deslocamento">
                                            <label class="custom-control-label" for="deslocamento">Deslocamento</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="data">Data:</label>
                                        <input type="date" class="form-control" id="editDataPrecursao" name="data" required>
                                    </div>

                                    <div id="mostra-edit-modo-precursao" class="d-none">
                                        <div class="form-group col-md-12">
                                            <label for="deslocamento">Modo:</label><br>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" id="editAndandoPrecursao" name="modo" class="form-check-input" value="ANDANDO">
                                                <label class="form-check-label" for="editAndandoPrecursao">Andando</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" id="editCarroPrecursao" name="modo" class="form-check-input" value="CARRO">
                                                <label class="form-check-label" for="editCarroPrecursao">Carro</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" id="editOutroPrecursao" name="modo" class="form-check-input" value="OUTRO">
                                                <label class="form-check-label" for="editOutroPrecursao">Outro</label>
                                                <input type="text" id="inputOutroPrecursao" name="modo_outro" class="form-control d-none">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="distancia">Distância(metros):</label>
                                            <input type="number" class="form-control" id="editDistanciaPrecursao" name="distancia">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="tempo">Tempo:</label>
                                            <input type="time" class="form-control" id="editTempoPrecursao" name="tempo">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="arquivo">Arquivo:</label>
                                        <input type="file" class="form-control" id="editArquivoPrecursao" name="arquivo">
                                        <input type="hidden" id="editArquivoPrecursaoAntigo" name="arquivo_antigo">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Observações</label>
                                        <textarea class="form-control" rows="3" id="editObservacaoPrecursao" name="observacao"></textarea>
                                    </div>
                                </div>

                            </div>
                        </div><!-- Fim col-sm-12 -->
                    </div><!-- Final da row -->

            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Editar</button>
            </div>
            </form>
        </div>
    </div>
</div>